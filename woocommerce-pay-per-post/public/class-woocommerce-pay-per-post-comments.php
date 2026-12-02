<?php

/**
 * Comments on protected posts, on every path that reads or adds them.
 *
 * Settings > Paywall > "Who can comment on protected posts" is applied to the
 * post's own page by Woocommerce_Pay_Per_Post_Public::should_disable_comments(),
 * on template_redirect. Nothing else runs template_redirect for that post: not
 * the REST API, not a feed, not a comment list on another page, not
 * wp-comments-post.php. This class applies the same choice there.
 *
 * It decides per post (hidden_from_viewer()), never from a global, and it only
 * ever hides or closes. It never opens comments, so what the post's own page
 * shows is still should_disable_comments()' decision.
 *
 * Three things keep it from breaking what is not a visitor reading comments:
 *  - it stands aside in wp-admin screens, WP-CLI and cron, before init, and
 *    for anyone who can edit posts (they read every comment in wp-admin);
 *  - it hides only the comment types a visitor reads (TYPES). Other plugins
 *    keep their own records as comments on a post, and those are left alone;
 *  - a query across posts is filtered in its SQL, so its rows, its count and
 *    its paging agree. Filtering the rows afterwards would leave the count
 *    telling a visitor whether a search matched a hidden comment.
 *
 * @package Woocommerce_pay_per_post
 */
/**
 * Class Woocommerce_Pay_Per_Post_Comments
 */
class Woocommerce_Pay_Per_Post_Comments {
    /**
     * The comment types a visitor reads as comments. `review` is WooCommerce's
     * product review. A stored empty type is a comment from before WordPress 5.5.
     */
    private const TYPES = [
        'comment',
        'pingback',
        'trackback',
        'review'
    ];

    /**
     * Added to a comment query's cache_domain when its SQL is filtered. The
     * comment query cache is keyed by the query's arguments, not its SQL, so
     * without it a visitor could be served the list cached for an editor.
     */
    private const CACHE_DOMAIN = ':wc_ppp_visitor';

    /**
     * Decisions made in this request: [ site:user:post => [ setting => hidden ] ].
     *
     * @var array<string,array<string,bool>>
     */
    private static $decisions = [];

    /**
     * What should_disable_comments() found for the post a page request is for:
     * [ site:user:post => has access ]. See page_decided().
     *
     * @var array<string,bool>
     */
    private static $page_access = [];

    /**
     * Protected posts whose comments this viewer may read, found so far in this
     * request: [ site:user => [ post id => true ] ]. A query across posts lets
     * these through.
     *
     * @var array<string,array<int,bool>>
     */
    private static $readable = [];

    /**
     * True while a decision is being made: a comment query the access check
     * runs on the way is not ours to filter, and must not start another
     * decision.
     *
     * @var bool
     */
    private static $deciding = false;

    /**
     * Forget the decisions made so far. For tests, which change access within
     * one process.
     */
    public static function reset() : void {
        self::$decisions = [];
        self::$page_access = [];
        self::$readable = [];
    }

    /**
     * Whether the current viewer must not see, count or add comments on a post.
     *
     * True when all of these hold, which is the rule should_disable_comments()
     * applies on the post's page:
     *  - the setting is Nobody, or Customers with access (premium);
     *  - the post is of a protected post type and has products;
     *  - under Customers with access, the viewer has no access to the post.
     *
     * @param int $post_id
     *
     * @return bool
     */
    public static function hidden_from_viewer( $post_id ) : bool {
        $post_id = (int) $post_id;
        if ( $post_id <= 0 || self::$deciding || !self::serves_a_visitor() ) {
            return false;
        }
        $mode = self::mode();
        if ( 'everyone' === $mode ) {
            return false;
        }
        $key = self::viewer() . ':' . $post_id;
        if ( !isset( self::$decisions[$key][$mode] ) ) {
            self::$deciding = true;
            try {
                self::$decisions[$key][$mode] = self::decide( $post_id, $mode );
            } finally {
                self::$deciding = false;
            }
        }
        return self::$decisions[$key][$mode];
    }

    /**
     * should_disable_comments() reports whether the customer has access to the
     * post the page request is for, so the rest of the request agrees with the
     * page instead of asking again.
     *
     * Asking again gives a different answer for Limited views: the page decides
     * before the view being served is recorded, and anything asked after
     * the_content finds that view already counted. On a customer's last allowed
     * view the content showed and the comments did not.
     *
     * @param int  $post_id
     * @param bool $has_access
     */
    public static function page_decided( $post_id, bool $has_access ) : void {
        $key = self::viewer() . ':' . (int) $post_id;
        self::$page_access[$key] = $has_access;
        // Anything decided earlier in the request did not know.
        unset(self::$decisions[$key], self::$readable[self::viewer()][(int) $post_id]);
    }

    /**
     * The current site and user, for the keys above. A decision for post 11 of
     * one site says nothing about post 11 of another.
     *
     * @return string
     */
    private static function viewer() : string {
        return get_current_blog_id() . ':' . get_current_user_id();
    }

    /**
     * The setting, read the way should_disable_comments() reads it.
     *
     * @return string everyone | customers | nobody
     */
    private static function mode() : string {
        $mode = ( get_option( WC_PPP_SLUG . '_turn_off_comments_when_protected', true ) ? 'nobody' : 'everyone' );
        return $mode;
    }

    /**
     * False where no visitor is being served:
     *  - before init, when neither the user nor the other plugins this reads
     *    protection through are ready, and nothing is being output;
     *  - WP-CLI and cron;
     *  - wp-admin screens (comment moderation must list every comment);
     *  - anyone who can edit posts. wp-admin's Comments screen shows them every
     *    comment on a published post, and it refills its list over
     *    admin-ajax.php, which is not a wp-admin screen.
     *
     * @return bool
     */
    private static function serves_a_visitor() : bool {
        if ( !did_action( 'init' ) || defined( 'WP_CLI' ) && WP_CLI || wp_doing_cron() ) {
            return false;
        }
        if ( Woocommerce_Pay_Per_Post_Helper::is_wp_admin_request( 0 ) ) {
            return false;
        }
        return !self::edits_posts();
    }

    /**
     * Whether the current user can edit posts, or posts of a protected type
     * that has capabilities of its own.
     *
     * @return bool
     */
    private static function edits_posts() : bool {
        if ( !is_user_logged_in() ) {
            return false;
        }
        if ( current_user_can( 'edit_posts' ) ) {
            return true;
        }
        foreach ( Woocommerce_Pay_Per_Post_Helper::get_post_types() as $post_type ) {
            $type = get_post_type_object( $post_type );
            if ( $type && current_user_can( $type->cap->edit_posts ) ) {
                return true;
            }
        }
        return false;
    }

    /**
     * @param int    $post_id
     * @param string $mode customers | nobody
     *
     * @return bool
     */
    private static function decide( int $post_id, string $mode ) : bool {
        $post_type = get_post_type( $post_id );
        if ( !$post_type || !in_array( $post_type, Woocommerce_Pay_Per_Post_Helper::get_post_types(), true ) ) {
            return false;
        }
        $products = Woocommerce_Pay_Per_Post_Helper::get_post_protection( $post_id )['product_ids'];
        if ( !is_array( $products ) || empty( $products[0] ) ) {
            return false;
        }
        $hidden = !current_user_can( 'edit_post', $post_id );
        if ( $hidden && 'customers' === $mode ) {
        }
        if ( !$hidden ) {
            self::$readable[self::viewer()][$post_id] = true;
        }
        return $hidden;
    }

    /**
     * Whether the viewer has access to a post that this request is not
     * serving a view of: a REST request, a feed, a comment being submitted.
     *
     * Limited views counts "the view being served" towards the allowance. No
     * view is being served here, so it is not counted: a customer who is on
     * their last allowed view still has access when the comment they write on
     * it arrives.
     *
     * @param int $post_id
     *
     * @return bool
     */
    private static function has_access_between_views( int $post_id ) : bool {
        add_filter( 'wc_pay_per_post_enable_pageview_fix', [__CLASS__, 'no_view_is_being_served'], PHP_INT_MAX );
        try {
            return Woocommerce_Pay_Per_Post_Helper::has_access( $post_id, false );
        } finally {
            remove_filter( 'wc_pay_per_post_enable_pageview_fix', [__CLASS__, 'no_view_is_being_served'], PHP_INT_MAX );
        }
    }

    /**
     * @return bool
     */
    public static function no_view_is_being_served() : bool {
        return false;
    }

    /**
     * @param object $comment
     *
     * @return bool
     */
    private static function is_visitor_comment( $comment ) : bool {
        $type = ( isset( $comment->comment_type ) ? (string) $comment->comment_type : '' );
        return '' === $type || in_array( $type, self::TYPES, true );
    }

    /**
     * The comment types a query asks for by name, as WP_Comment_Query reads
     * them. Empty when it asks for every type.
     *
     * @param array $vars WP_Comment_Query::$query_vars.
     *
     * @return string[]
     */
    private static function types_asked_for( array $vars ) : array {
        $types = [];
        foreach ( array_merge( (array) ($vars['type'] ?? []), (array) ($vars['type__in'] ?? []) ) as $type ) {
            switch ( $type ) {
                case '':
                case 'all':
                    break;
                case 'comments':
                    $types[] = 'comment';
                    break;
                case 'pings':
                    $types[] = 'pingback';
                    $types[] = 'trackback';
                    break;
                default:
                    $types[] = (string) $type;
            }
        }
        return array_values( array_unique( $types ) );
    }

    /**
     * SQL that is true for a comment a visitor may read in a query across
     * posts: it is not a visitor's comment, or its post is one this viewer is
     * known to read comments on, or its post has no protection.
     *
     * "Has protection" is the stored products, as should_disable_comments()
     * reads them, for the post types in Settings. The two stored forms of "no
     * products" are left out; any other odd value counts as protected here, and
     * hidden_from_viewer() has the last word on each row (the_comments).
     *
     * @return string Empty when no post type is protected.
     */
    private static function readable_sql() : string {
        global $wpdb;
        $post_types = array_values( array_filter( array_map( 'sanitize_key', Woocommerce_Pay_Per_Post_Helper::get_post_types() ) ) );
        if ( !$post_types ) {
            return '';
        }
        $types = array_merge( [''], self::TYPES );
        $type_marks = implode( ', ', array_fill( 0, count( $types ), '%s' ) );
        $post_marks = implode( ', ', array_fill( 0, count( $post_types ), '%s' ) );
        $readable = '';
        $known = array_map( 'intval', array_keys( self::$readable[self::viewer()] ?? [] ) );
        if ( $known ) {
            $readable = " OR {$wpdb->comments}.comment_post_ID IN ( " . implode( ', ', $known ) . ' )';
        }
        // phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- the marks are placeholders, and $readable is integers.
        return $wpdb->prepare( "( {$wpdb->comments}.comment_type NOT IN ( {$type_marks} ){$readable} OR NOT EXISTS (\n\t\t\t\tSELECT 1 FROM {$wpdb->postmeta} wc_ppp_meta\n\t\t\t\tINNER JOIN {$wpdb->posts} wc_ppp_posts ON wc_ppp_posts.ID = wc_ppp_meta.post_id\n\t\t\t\tWHERE wc_ppp_meta.post_id = {$wpdb->comments}.comment_post_ID\n\t\t\t\tAND wc_ppp_meta.meta_key = %s\n\t\t\t\tAND wc_ppp_meta.meta_value NOT IN ( '', 'a:0:{}', 'a:1:{i:0;s:0:\"\";}' )\n\t\t\t\tAND wc_ppp_posts.post_type IN ( {$post_marks} )\n\t\t\t) )", array_merge( $types, [WC_PPP_SLUG . '_product_ids'], $post_types ) );
        // phpcs:enable
    }

    /**
     * Drop the comments the viewer must not see from a list of comments.
     *
     * @param mixed $comments WP_Comment[] expected; anything else is returned as it came.
     *
     * @return mixed
     */
    private static function visible( $comments ) {
        if ( !is_array( $comments ) || !$comments || !self::serves_a_visitor() || 'everyone' === self::mode() ) {
            return $comments;
        }
        $post_ids = [];
        foreach ( $comments as $comment ) {
            if ( is_object( $comment ) && !empty( $comment->comment_post_ID ) && self::is_visitor_comment( $comment ) ) {
                $post_ids[(int) $comment->comment_post_ID] = true;
            }
        }
        if ( !$post_ids ) {
            return $comments;
        }
        // One query for the posts and one for their meta, however many posts
        // the comments belong to.
        _prime_post_caches( array_keys( $post_ids ), false, true );
        $hidden = [];
        foreach ( array_keys( $post_ids ) as $post_id ) {
            if ( self::hidden_from_viewer( $post_id ) ) {
                $hidden[$post_id] = true;
            }
        }
        if ( !$hidden ) {
            return $comments;
        }
        return array_values( array_filter( $comments, static function ( $comment ) use($hidden) {
            return !is_object( $comment ) || !isset( $hidden[(int) $comment->comment_post_ID] ) || !self::is_visitor_comment( $comment );
        } ) );
    }

    /**
     * comments_open and pings_open: closed wherever it is asked, so the REST
     * API, wp-comments-post.php and a trackback are refused where the post's
     * page offers no form.
     *
     * @param bool $open
     * @param int  $post_id
     *
     * @return bool
     */
    public function comments_open( $open, $post_id = 0 ) {
        if ( $open && self::hidden_from_viewer( $post_id ) ) {
            return false;
        }
        return $open;
    }

    /**
     * get_comments_number: zero in listings and feeds too.
     *
     * @param string|int $count
     * @param int        $post_id
     *
     * @return string|int
     */
    public function comments_number( $count, $post_id = 0 ) {
        return ( self::hidden_from_viewer( $post_id ) ? 0 : $count );
    }

    /**
     * pre_get_comments: change the query before it is cached and run.
     *
     * A query for one post is decided here: where the post's comments are
     * hidden, it loses the visitor's comment types and keeps the rest. A query
     * across posts is marked for filter_clauses().
     *
     * @param WP_Comment_Query $query
     */
    public function scope_query( $query ) {
        if ( !$query instanceof WP_Comment_Query || !self::serves_a_visitor() || 'everyone' === self::mode() ) {
            return;
        }
        $asked_types = self::types_asked_for( $query->query_vars );
        if ( $asked_types && !array_intersect( $asked_types, self::TYPES ) ) {
            // Another plugin's records. Not a visitor's comments.
            return;
        }
        $post_id = ( isset( $query->query_vars['post_id'] ) ? absint( $query->query_vars['post_id'] ) : 0 );
        if ( $post_id ) {
            if ( self::hidden_from_viewer( $post_id ) ) {
                self::leave_out_visitor_comments( $query );
            }
            return;
        }
        if ( !empty( $query->query_vars['post__in'] ) ) {
            $asked = wp_parse_id_list( $query->query_vars['post__in'] );
            _prime_post_caches( $asked, false, true );
            $visible = [];
            foreach ( $asked as $asked_id ) {
                if ( !self::hidden_from_viewer( $asked_id ) ) {
                    $visible[] = $asked_id;
                }
            }
            if ( count( $visible ) === count( $asked ) ) {
                return;
            }
            if ( !$visible ) {
                self::leave_out_visitor_comments( $query );
                return;
            }
            if ( $asked_types && !array_diff( $asked_types, self::TYPES ) ) {
                // Only visitor's comments were asked for, so the hidden posts have nothing to give.
                $query->query_vars['post__in'] = $visible;
                return;
            }
        }
        $readable = self::readable_sql();
        if ( '' !== $readable ) {
            $query->query_vars['cache_domain'] = ($query->query_vars['cache_domain'] ?? 'core') . self::CACHE_DOMAIN . md5( $readable );
        }
    }

    /**
     * @param WP_Comment_Query $query
     */
    private static function leave_out_visitor_comments( $query ) : void {
        $query->query_vars['type__not_in'] = array_values( array_unique( array_merge( array_filter( (array) ($query->query_vars['type__not_in'] ?? []) ), self::TYPES ) ) );
    }

    /**
     * comments_clauses: the query across posts that scope_query() marked.
     *
     * @param string[]         $clauses
     * @param WP_Comment_Query $query
     *
     * @return string[]
     */
    public function filter_clauses( $clauses, $query ) {
        if ( !is_array( $clauses ) || !$query instanceof WP_Comment_Query || false === strpos( (string) ($query->query_vars['cache_domain'] ?? ''), self::CACHE_DOMAIN ) ) {
            return $clauses;
        }
        $readable = self::readable_sql();
        if ( '' !== $readable ) {
            $where = ( isset( $clauses['where'] ) ? trim( (string) $clauses['where'] ) : '' );
            $clauses['where'] = ( '' === $where ? $readable : $where . ' AND ' . $readable );
        }
        return $clauses;
    }

    /**
     * comment_feed_where: the site's comment feed, which WP_Query reads with
     * SQL of its own. A post's own comment feed is left to filter_feed().
     *
     * @param string   $where Starts with WHERE.
     * @param WP_Query $query
     *
     * @return string
     */
    public function filter_feed_where( $where, $query ) {
        if ( !is_string( $where ) || !$query instanceof WP_Query || $query->is_singular || !self::serves_a_visitor() || 'everyone' === self::mode() ) {
            return $where;
        }
        $readable = self::readable_sql();
        return ( '' === $readable ? $where : $where . ' AND ' . $readable );
    }

    /**
     * the_comments: the last word on every row a comment query returns.
     *
     * @param WP_Comment[] $comments
     *
     * @return WP_Comment[]
     */
    public function filter_results( $comments ) {
        return self::visible( $comments );
    }

    /**
     * wp: comment feeds do not use WP_Comment_Query. WP_Query reads them with
     * its own SQL and keeps them on the main query, where the feed template
     * loops over them. This is the last word on a feed's rows, and the only
     * one on a post's own comment feed.
     */
    public function filter_feed() {
        global $wp_query;
        if ( !$wp_query instanceof WP_Query || !$wp_query->is_comment_feed || empty( $wp_query->comments ) ) {
            return;
        }
        $visible = self::visible( $wp_query->comments );
        if ( count( $visible ) !== count( $wp_query->comments ) ) {
            $wp_query->comments = $visible;
            $wp_query->comment_count = count( $visible );
        }
    }

    /**
     * rest_request_before_callbacks: one comment by id is read with
     * get_comment(), not a query, so nothing above sees it.
     *
     * @param mixed           $response
     * @param array           $handler
     * @param WP_REST_Request $request
     *
     * @return mixed
     */
    public function rest_single_comment( $response, $handler, $request ) {
        if ( is_wp_error( $response ) || empty( $handler['callback'] ) || !is_array( $handler['callback'] ) || 2 !== count( $handler['callback'] ) ) {
            return $response;
        }
        list( $controller, $method ) = array_values( $handler['callback'] );
        if ( !$controller instanceof WP_REST_Comments_Controller || 'get_item' !== $method ) {
            return $response;
        }
        $comment = get_comment( (int) $request['id'] );
        if ( $comment && self::is_visitor_comment( $comment ) && self::hidden_from_viewer( $comment->comment_post_ID ) ) {
            return new WP_Error('rest_cannot_read', __( 'Sorry, you are not allowed to read this comment.', 'wc_pay_per_post' ), [
                'status' => rest_authorization_required_code(),
            ]);
        }
        return $response;
    }

}

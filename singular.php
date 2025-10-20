<?php 

$post_id = get_the_ID();
get_header(); 
?>

<section class="section wb">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                <div class="page-wrapper">
                    <div class="blog-title-area">
                        <ol class="breadcrumb hidden-xs-down">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Blog</a></li>
                            <li class="breadcrumb-item active">The golden rules you need to know for a positive life</li>
                        </ol>

                        <?php 
                        $categories = get_the_terms( $post_id, 'category' );
                        if ( $categories && ! is_wp_error( $categories ) ) {
                            foreach ( $categories as $category ) {
                                echo '<span class="color-aqua"><a href="' . esc_url( get_term_link( $category ) ) . '">' . esc_html( $category->name ) . '</a></span>';
                            }
                        }
                        ?>

                        <h3>
                            <?php echo get_the_title() ?>
                        </h3>

                        <div class="blog-meta big-meta">
                            <small>
                            <a href="<?php echo esc_url( get_year_link( get_the_time('Y', $post_id) ) ); ?>" title="">
                                <?php echo get_the_date('d M, Y', $post_id); ?>
                            </a>
                            </small>
                            <small><a href="blog-author.html" title="">by Jessica</a></small>
                            <small><a href="#" title=""><i class="fa fa-eye"></i> 2344</a></small>
                        </div>

                        <div class="post-sharing">
                            <ul class="list-inline">

                            <?php 
                                $post_link = get_permalink( $post_id );
                            ?>


                                <li>
                                    <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( $post_link ); ?>">
                                        <i class="fa fa-facebook"></i> <span class="down-mobile">Share on Facebook</span>
                                    </a>
                                </li>
                                <li>
                                    <a target="_blank" href="https://twitter.com/intent/tweet?url=<?php echo urlencode( $post_link ); ?>">
                                        <i class="fa fa-twitter"></i> <span class="down-mobile">Tweet on Twitter</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <?php if ( has_post_thumbnail( $post_id ) ) { ?>
                        <div class="single-post-media">
                            <?php 
                            if ( has_post_thumbnail( $post_id ) ) {
                                echo get_the_post_thumbnail( $post_id, 'full', ['class'=>'img-fluid'] );
                            } else {
                                echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/img/placeholder.jpg' ) . '" alt="" class="img-fluid">';
                            }
                            ?>

                        </div>
                        <?php } ?>

                    <div class="blog-content">
                        <?php echo apply_filters('the_content', get_post_field('post_content', $post_id)); ?>
                    </div>

                    <div class="blog-title-area">
                        <div class="tag-cloud-single">
                            <span>Tags</span>
                            <?php 
                                $tags = get_the_terms( $post_id, 'post_tag' );
                                if ( $tags && ! is_wp_error( $tags ) ) {
                                    foreach ( $tags as $tag ) {
                                        echo '<small><a href="' . esc_url( get_term_link( $tag ) ) . '">' . esc_html( $tag->name ) . '</a></small> ';
                                    }
                                }
                            ?>

                        </div>

                        <div class="post-sharing">
                            <ul class="list-inline">
                                <li><a href="#" class="fb-button btn btn-primary"><i class="fa fa-facebook"></i> <span class="down-mobile">Share on Facebook</span></a></li>
                                <li><a href="#" class="tw-button btn btn-primary"><i class="fa fa-twitter"></i> <span class="down-mobile">Tweet on Twitter</span></a></li>
                                <li><a href="#" class="gp-button btn btn-primary"><i class="fa fa-google-plus"></i></a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="banner-spot clearfix">
                                <div class="banner-img">
                                    <img src="upload/banner_01.jpg" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="invis1">


                    <?php 
                    $next_post = get_next_post();
                    $prev_post = get_previous_post();   
                    ?>

                    <div class="custombox prevnextpost clearfix">
                        <div class="row">
                            <?php if ( is_object($prev_post) ) : ?>
                                <div class="col-lg-6">
                                    <div class="blog-list-widget">
                                        <div class="list-group">
                                            <a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" class="list-group-item list-group-item-action flex-column align-items-start">
                                                <div class="w-100 justify-content-between text-right">
                                                    <?php echo get_the_post_thumbnail( $prev_post->ID, 'thumbnail', array( 'class' => 'img-fluid float-right' ) ); ?>
                                                    <h5 class="mb-1"><?php echo esc_html( $prev_post->post_title ); ?></h5>
                                                    <small>Prev Post</small>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ( is_object($next_post) ) : ?>
                                <div class="col-lg-6">
                                    <div class="blog-list-widget">
                                        <div class="list-group">
                                            <a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" class="list-group-item list-group-item-action flex-column align-items-start">
                                                <div class="w-100 justify-content-between">
                                                    <?php echo get_the_post_thumbnail( $next_post->ID, 'thumbnail', array( 'class' => 'img-fluid float-left' ) ); ?>
                                                    <h5 class="mb-1"><?php echo esc_html( $next_post->post_title ); ?></h5>
                                                    <small>Next Post</small>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>


                    <hr class="invis1">

                    <div class="custombox authorbox clearfix">
                        <h4 class="small-title">About author</h4>
                        <div class="row">
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                <img src="upload/author.jpg" alt="" class="img-fluid rounded-circle">
                            </div>
                            <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                                <h4><a href="#">Jessica</a></h4>
                                <p>
                                    Quisque sed tristique felis. Lorem <a href="#">visit my website</a> amet, consectetur adipiscing elit.
                                    Phasellus quis mi auctor, tincidunt nisl eget, finibus odio...
                                </p>
                                <div class="topsocial">
                                    <a href="#" data-toggle="tooltip" title="Facebook"><i class="fa fa-facebook"></i></a>
                                    <a href="#" data-toggle="tooltip" title="Youtube"><i class="fa fa-youtube"></i></a>
                                    <a href="#" data-toggle="tooltip" title="Pinterest"><i class="fa fa-pinterest"></i></a>
                                    <a href="#" data-toggle="tooltip" title="Twitter"><i class="fa fa-twitter"></i></a>
                                    <a href="#" data-toggle="tooltip" title="Instagram"><i class="fa fa-instagram"></i></a>
                                    <a href="#" data-toggle="tooltip" title="Website"><i class="fa fa-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="invis1">

                    <div class="custombox clearfix">
                        <h4 class="small-title">You may also like</h4>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="blog-box">
                                    <div class="post-media">
                                        <a href="single.html" title="">
                                            <img src="upload/menu_06.jpg" alt="" class="img-fluid">
                                            <div class="hovereffect"><span></span></div>
                                        </a>
                                    </div>
                                    <div class="blog-meta">
                                        <h4><a href="single.html" title="">We are guests of ABC Design Studio</a></h4>
                                        <small><a href="blog-category-01.html" title="">Trends</a></small>
                                        <small><a href="blog-category-01.html" title="">21 July, 2017</a></small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="blog-box">
                                    <div class="post-media">
                                        <a href="single.html" title="">
                                            <img src="upload/menu_07.jpg" alt="" class="img-fluid">
                                            <div class="hovereffect"><span></span></div>
                                        </a>
                                    </div>
                                    <div class="blog-meta">
                                        <h4><a href="single.html" title="">Nostalgia at work with family</a></h4>
                                        <small><a href="blog-category-01.html" title="">News</a></small>
                                        <small><a href="blog-category-01.html" title="">20 July, 2017</a></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="invis1">

                    <div class="custombox clearfix">
                        <h4 class="small-title">3 Comments</h4>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="comments-list">
                                    <div class="media">
                                        <a class="media-left" href="#">
                                            <img src="upload/author.jpg" alt="" class="rounded-circle">
                                        </a>
                                        <div class="media-body">
                                            <h4 class="media-heading user_name">Amanda Martines <small>5 days ago</small></h4>
                                            <p>Exercitation photo booth stumptown tote bag Banksy...</p>
                                            <a href="#" class="btn btn-primary btn-sm">Reply</a>
                                        </div>
                                    </div>

                                    <div class="media">
                                        <a class="media-left" href="#">
                                            <img src="upload/author_01.jpg" alt="" class="rounded-circle">
                                        </a>
                                        <div class="media-body">
                                            <h4 class="media-heading user_name">Baltej Singh <small>5 days ago</small></h4>
                                            <p>Drinking vinegar stumptown yr pop-up artisan sunt...</p>
                                            <a href="#" class="btn btn-primary btn-sm">Reply</a>
                                        </div>
                                    </div>

                                    <div class="media last-child">
                                        <a class="media-left" href="#">
                                            <img src="upload/author_02.jpg" alt="" class="rounded-circle">
                                        </a>
                                        <div class="media-body">
                                            <h4 class="media-heading user_name">Marie Johnson <small>5 days ago</small></h4>
                                            <p>Kickstarter seitan retro. Drinking vinegar stumptown...</p>
                                            <a href="#" class="btn btn-primary btn-sm">Reply</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="invis1">

                    <div class="custombox clearfix">
                        <h4 class="small-title">Leave a Reply</h4>
                        <div class="row">
                            <div class="col-lg-12">
                                <form class="form-wrapper">
                                    <input type="text" class="form-control" placeholder="Your name">
                                    <input type="text" class="form-control" placeholder="Email address">
                                    <input type="text" class="form-control" placeholder="Website">
                                    <textarea class="form-control" placeholder="Your comment"></textarea>
                                    <button type="submit" class="btn btn-primary">Submit Comment</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                <div class="sidebar">
                    <div class="widget">
                        <h2 class="widget-title">Search</h2>
                        <form class="form-inline search-form">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Search on the site">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search"></i>
                            </button>
                        </form>
                    </div>

                    <div class="widget">
                        <h2 class="widget-title">Recent Posts</h2>
                        <div class="blog-list-widget">
                            <div class="list-group">
                                <a href="single.html" class="list-group-item list-group-item-action flex-column align-items-start">
                                    <div class="w-100 justify-content-between">
                                        <img src="upload/blog_square_01.jpg" alt="" class="img-fluid float-left">
                                        <h5 class="mb-1">5 Beautiful buildings you need to before dying</h5>
                                        <small>12 Jan, 2016</small>
                                    </div>
                                </a>

                                <a href="single.html" class="list-group-item list-group-item-action flex-column align-items-start">
                                    <div class="w-100 justify-content-between">
                                        <img src="upload/blog_square_02.jpg" alt="" class="img-fluid float-left">
                                        <h5 class="mb-1">Let's make an introduction for creative life</h5>
                                        <small>11 Jan, 2016</small>
                                    </div>
                                </a>

                                <a href="single.html" class="list-group-item list-group-item-action flex-column align-items-start">
                                    <div class="w-100 last-item justify-content-between">
                                        <img src="upload/blog_square_03.jpg" alt="" class="img-fluid float-left">
                                        <h5 class="mb-1">Did you see the most beautiful sea in the world?</h5>
                                        <small>07 Jan, 2016</small>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="widget">
                        <h2 class="widget-title">Advertising</h2>
                        <div class="banner-spot clearfix">
                            <div class="banner-img">
                                <img src="upload/banner_03.jpg" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div>

                    <div class="widget">
                        <h2 class="widget-title">Instagram Feed</h2>
                        <div class="instagram-wrapper clearfix">
                            <a href="#"><img src="upload/insta_01.jpeg" alt="" class="img-fluid"></a>
                            <a href="#"><img src="upload/insta_02.jpeg" alt="" class="img-fluid"></a>
                            <a href="#"><img src="upload/insta_03.jpeg" alt="" class="img-fluid"></a>
                            <a href="#"><img src="upload/insta_04.jpeg" alt="" class="img-fluid"></a>
                            <a href="#"><img src="upload/insta_05.jpeg" alt="" class="img-fluid"></a>
                            <a href="#"><img src="upload/insta_06.jpeg" alt="" class="img-fluid"></a>
                            <a href="#"><img src="upload/insta_07.jpeg" alt="" class="img-fluid"></a>
                            <a href="#"><img src="upload/insta_08.jpeg" alt="" class="img-fluid"></a>
                            <a href="#"><img src="upload/insta_09.jpeg" alt="" class="img-fluid"></a>
                        </div>
                    </div>

                    <div class="widget">
                        <h2 class="widget-title">Popular Categories</h2>
                        <div class="link-widget">
                            <ul>
                                <li><a href="#">Fashion <span>(21)</span></a></li>
                                <li><a href="#">Lifestyle <span>(15)</span></a></li>
                                <li><a href="#">Art & Design <span>(31)</span></a></li>
                                <li><a href="#">Health Beauty <span>(22)</span></a></li>
                                <li><a href="#">Clothing <span>(66)</span></a></li>
                                <li><a href="#">Entertainment <span>(11)</span></a></li>
                                <li><a href="#">Food & Drink <span>(87)</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

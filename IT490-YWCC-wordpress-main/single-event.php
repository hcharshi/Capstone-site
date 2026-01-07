<?php
/**
 * The template for displaying single event
 *
 * @package YWCC_Capstone
 */

get_header(); ?>

<section id="inner-headline">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="pageTitle">
                    <a href="<?php echo get_post_type_archive_link('event'); ?>">Events</a> | 
                    <?php the_title(); ?>
                </h2>
            </div>
        </div>
    </div>
</section>

<section id="content">
    <div class="container">
        <?php while (have_posts()) : the_post(); 
            $event_date = get_post_meta(get_the_ID(), '_event_date', true);
            $event_time = get_post_meta(get_the_ID(), '_event_time', true);
            $event_location = get_post_meta(get_the_ID(), '_event_location', true);
            $registration_link = get_post_meta(get_the_ID(), '_event_registration_link', true);
            $event_capacity = get_post_meta(get_the_ID(), '_event_capacity', true);
            
            $event_type = get_post_meta(get_the_ID(), '_event_type', true);
            $event_sponsors = get_post_meta(get_the_ID(), '_event_sponsors', true);
            
            $is_past = false;
            if ($event_date && strtotime($event_date) < time()) {
                $is_past = true;
            }
        ?>
        <div class="row">
            <div class="col-lg-8">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="event-featured-image" style="margin-bottom: 30px;">
                        <?php the_post_thumbnail('large', array('class' => 'img-responsive')); ?>
                    </div>
                <?php endif; ?>
                
                <article>
                    <h1><?php the_title(); ?></h1>
                    
                    <?php if ($is_past) : ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> This event has already taken place.
                        </div>
                    <?php endif; ?>
                    
                    <div class="event-details-box" style="background: #f8f8f8; padding: 20px; margin-bottom: 30px;">
                        <div class="row">
                            <div class="col-md-6">
                                <?php if ($event_date) : ?>
                                    <p><strong><i class="fa fa-calendar"></i> Date:</strong> <?php echo date('F j, Y', strtotime($event_date)); ?></p>
                                <?php endif; ?>
                                <?php if ($event_time) : ?>
                                    <p><strong><i class="fa fa-clock-o"></i> Time:</strong> <?php echo date('g:i A', strtotime($event_time)); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <?php if ($event_location) : ?>
                                    <p><strong><i class="fa fa-map-marker"></i> Location:</strong> <?php echo esc_html($event_location); ?></p>
                                <?php endif; ?>
                                <?php if ($event_capacity) : ?>
                                    <p><strong><i class="fa fa-users"></i> Capacity:</strong> <?php echo esc_html($event_capacity); ?> attendees</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php if (!$is_past && $registration_link) : ?>
                            <div style="margin-top: 20px;">
                                <a href="<?php echo esc_url($registration_link); ?>" class="btn btn-theme btn-lg" target="_blank">
                                    <i class="fa fa-check-square-o"></i> Register for This Event
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <h3>Event Description</h3>
                    <?php the_content(); ?>
                    
                    <?php if ($event_sponsors) : ?>
                        <h3>Event Sponsors</h3>
                        <p><?php echo wpautop($event_sponsors); ?></p>
                    <?php endif; ?>
                </article>
            </div>
            
            <div class="col-lg-4">
                <!-- Add to Calendar Widget -->
                <?php if (!$is_past && $event_date) : ?>
                    <div class="widget" style="background: #C22731; color: #fff; padding: 20px; margin-bottom: 30px;">
                        <h4 style="color: #fff;"><i class="fa fa-calendar-plus-o"></i> Save the Date</h4>
                        <p>Add this event to your calendar</p>
                        <?php
                        $cal_title = urlencode(get_the_title());
                        $cal_date = date('Ymd', strtotime($event_date));
                        $cal_time = $event_time ? date('His', strtotime($event_time)) : '000000';
                        $cal_location = urlencode($event_location);
                        $cal_details = urlencode(strip_tags(get_the_excerpt()));
                        ?>
                        <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text=<?php echo $cal_title; ?>&dates=<?php echo $cal_date . 'T' . $cal_time; ?>/<?php echo $cal_date . 'T' . $cal_time; ?>&details=<?php echo $cal_details; ?>&location=<?php echo $cal_location; ?>" 
                           target="_blank" class="btn btn-default btn-sm">
                            <i class="fa fa-google"></i> Google Calendar
                        </a>
                    </div>
                <?php endif; ?>
                
                <?php if ($event_type) : ?>
                    <div class="widget">
                        <h4>Event Type</h4>
                        <p class="label label-primary" style="font-size: 14px;"><?php echo esc_html($event_type); ?></p>
                    </div>
                <?php endif; ?>
                
                <!-- Related Events -->
                <?php
                $related_events = new WP_Query(array(
                    'post_type' => 'event',
                    'posts_per_page' => 3,
                    'post__not_in' => array(get_the_ID()),
                    'meta_key' => '_event_date',
                    'orderby' => 'meta_value',
                    'order' => 'ASC',
                    'meta_query' => array(
                        array(
                            'key' => '_event_date',
                            'value' => date('Y-m-d'),
                            'compare' => '>=',
                            'type' => 'DATE'
                        )
                    )
                ));
                
                if ($related_events->have_posts()) : ?>
                    <div class="widget">
                        <h4>Upcoming Events</h4>
                        <ul class="link-list">
                            <?php while ($related_events->have_posts()) : $related_events->the_post(); 
                                $rel_event_date = get_post_meta(get_the_ID(), '_event_date', true);
                                ?>
                                <li>
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    <?php if ($rel_event_date) : ?>
                                        <br><small class="text-muted"><?php echo date('M j, Y', strtotime($rel_event_date)); ?></small>
                                    <?php endif; ?>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                    <?php wp_reset_postdata(); ?>
                <?php endif; ?>
                
                <div class="widget" style="background: #f8f8f8; padding: 20px;">
                    <h4>Sponsor an event</h4>
                    <p>Showcase your brand and connect with talented students by sponsoring YWCC events.</p>
                    <a href="<?php echo get_permalink(get_page_by_path('become-sponsor')); ?>" class="btn btn-theme btn-block">Learn About Sponsorship</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<?php get_footer(); ?>
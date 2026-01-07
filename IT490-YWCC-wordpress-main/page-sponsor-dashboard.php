<?php
/**
 * Template Name: Sponsor Dashboard
 * Description: Dashboard for logged-in sponsors
 *
 * @package YWCC_Capstone
 */


if (!is_user_logged_in()) {
    wp_redirect(home_url('/sponsor-login'));
    exit;
}

// check if user has sponsor role
$user = wp_get_current_user();
if (!in_array('sponsor', (array) $user->roles)) {
    wp_redirect(home_url());
    exit;
}

get_header(); ?>

<section id="inner-headline">
    <div class="container">
        <div class="row">

            <div class="col-lg-12">
                <h2 class="pageTitle">Sponsor Dashboard</h2>
            </div>
        </div>
    </div>
</section>

<section id="content">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3>Welcome, <?php echo esc_html($user->display_name); ?>!</h3>
                <p class="lead">Manage your sponsored projects and access exclusive content.</p>
            </div>
        </div>
        

        <div class="row" style="margin-top: 30px;">
            <?php

            $sponsor_company_id = get_user_meta($user->ID, 'sponsor_company_id', true);
            
            // count sponsored projects
            $sponsored_projects = new WP_Query(array(
                'post_type' => 'project',
                'meta_key' => '_project_sponsor',
                'meta_value' => $sponsor_company_id,
                'posts_per_page' => -1
            ));
            $project_count = $sponsored_projects->found_posts;
            
            // Get sponsor level
            $sponsor_level = get_user_meta($user->ID, 'sponsor_level', true);
            ?>
            
            <div class="col-md-3">
                <div class="dashboard-metric">
                    <h3><?php echo $project_count; ?></h3>
                    <p>Sponsored Projects</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-metric">
                    <h3><?php echo ucfirst($sponsor_level ?: 'Silver'); ?></h3>
                    <p>Sponsor Level</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-metric">
                    <h3><?php echo count_user_posts($user->ID, 'event'); ?></h3>
                    <p>Events Attended</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-metric">
                    <h3><?php echo date('Y'); ?></h3>
                    <p>Partnership Year</p>
                </div>
            </div>
        </div>
        
        <!-- Tabbed Content -->
        <div class="row" style="margin-top: 40px;">
            <div class="col-lg-12">
                <ul class="nav nav-tabs">
                    <li class="active"><a href="#projects" data-toggle="tab">My Projects</a></li>
                    <li><a href="#documents" data-toggle="tab">Documents</a></li>
                    <li><a href="#events" data-toggle="tab">Events</a></li>
                    <li><a href="#contact" data-toggle="tab">Contact Team</a></li>
                    <li><a href="#profile" data-toggle="tab">Profile</a></li>
                </ul>
                
                <div class="tab-content" style="padding-top: 20px;">
                    <!-- My Projects Tab -->
                    <div class="tab-pane active" id="projects">
                        <h4>Your Sponsored Projects</h4>
                        <?php if ($sponsored_projects->have_posts()) : ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Project Title</th>
                                            <th>Team Members</th>
                                            <th>Status</th>
                                            <th>Last Updated</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($sponsored_projects->have_posts()) : $sponsored_projects->the_post();
                                            $team_members = get_post_meta(get_the_ID(), '_project_team_members', true);
                                            $project_status = get_post_meta(get_the_ID(), '_project_status', true) ?: 'In Progress';
                                            ?>
                                            <tr>
                                                <td><strong><?php the_title(); ?></strong></td>
                                                <td><?php echo esc_html($team_members); ?></td>
                                                <td>
                                                    <span class="label label-<?php echo $project_status == 'Completed' ? 'success' : 'primary'; ?>">
                                                        <?php echo esc_html($project_status); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo get_the_modified_date(); ?></td>
                                                <td>
                                                    <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-theme">View Details</a>
                                                    <?php
                                                    $project_files = get_post_meta(get_the_ID(), '_project_deliverables', true);
                                                    if ($project_files) : ?>
                                                        <a href="#" class="btn btn-sm btn-default" data-toggle="modal" data-target="#files-<?php echo get_the_ID(); ?>">
                                                            <i class="fa fa-download"></i> Files
                                                        </a>
                                                        
                                                        <!-- Files Modal -->
                                                        <div class="modal fade" id="files-<?php echo get_the_ID(); ?>" tabindex="-1">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        <h4 class="modal-title">Project Deliverables</h4>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <?php echo wpautop($project_files); ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else : ?>
                            <p>You don't have any sponsored projects yet. <a href="<?php echo get_permalink(get_page_by_path('become-sponsor')); ?>">Start a new project</a></p>
                        <?php endif;
                        wp_reset_postdata(); ?>
                    </div>
                    
                    <!-- Documents Tab -->
                    <div class="tab-pane" id="documents">
                        <h4>Sponsor Resources</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Program Documents</h5>
                                <ul class="link-list">
                                    <li><a href="#"><i class="fa fa-file-pdf-o"></i> Sponsor Handbook 2025</a></li>
                                    <li><a href="#"><i class="fa fa-file-pdf-o"></i> Project Guidelines</a></li>
                                    <li><a href="#"><i class="fa fa-file-pdf-o"></i> Intellectual Property Agreement</a></li>
                                    <li><a href="#"><i class="fa fa-file-pdf-o"></i> Timeline and Milestones</a></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>Templates & Forms</h5>
                                <ul class="link-list">
                                    <li><a href="#"><i class="fa fa-file-word-o"></i> Project Proposal Template</a></li>
                                    <li><a href="#"><i class="fa fa-file-word-o"></i> Progress Report Template</a></li>
                                    <li><a href="#"><i class="fa fa-file-excel-o"></i> Budget Template</a></li>
                                    <li><a href="#"><i class="fa fa-file-pdf-o"></i> Evaluation Form</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Events Tab -->
                    <div class="tab-pane" id="events">
                        <h4>Exclusive Sponsor Events</h4>
                        <?php
                        $sponsor_events = new WP_Query(array(
                            'post_type' => 'event',
                            'posts_per_page' => 10,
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
                        
                        if ($sponsor_events->have_posts()) : ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Location</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($sponsor_events->have_posts()) : $sponsor_events->the_post();
                                        $event_date = get_post_meta(get_the_ID(), '_event_date', true);
                                        $event_type = get_post_meta(get_the_ID(), '_event_type', true);
                                        $event_location = get_post_meta(get_the_ID(), '_event_location', true);
                                        ?>
                                        <tr>
                                            <td><?php the_title(); ?></td>
                                            <td><?php echo $event_date ? date('M j, Y', strtotime($event_date)) : 'TBA'; ?></td>
                                            <td><?php echo esc_html($event_type); ?></td>
                                            <td><?php echo esc_html($event_location); ?></td>
                                            <td><a href="<?php the_permalink(); ?>" class="btn btn-sm btn-theme">Details</a></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else : ?>
                            <p>No upcoming events scheduled.</p>
                        <?php endif;
                        wp_reset_postdata(); ?>
                    </div>
                    
                    <!-- Contact Tab -->
                    <div class="tab-pane" id="contact">
                        <h4>Your YWCC Contacts</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="well">
                                    <h5>Program Director</h5>
                                    <p>
                                        <strong>Firstname Lastname</strong><br>
                                        Email: email@email.com<br>
                                        Phone: (123) 456-7890
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="well">
                                </div>
                            </div>
                        </div>
                        <hr>
                        <h5>Quick Contact Form</h5>
                        <form method="post" action="">
                            <div class="form-group">
                                <label>Subject</label>
                                <input type="text" name="subject" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Message</label>
                                <textarea name="message" class="form-control" rows="4" required></textarea>
                            </div>
                            <button type="submit" name="send_message" class="btn btn-theme">Send Message</button>
                        </form>
                    </div>
                    
                    <!-- pofile Tab -->
                    <div class="tab-pane" id="profile">
                        <h4>Sponsor Profile</h4>
                        <?php
                        $company_name = get_user_meta($user->ID, 'company_name', true);
                        $company_website = get_user_meta($user->ID, 'company_website', true);
                        $sponsor_since = get_user_meta($user->ID, 'sponsor_since', true);
                        ?>
                        <form method="post" action="">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Contact Name</label>
                                        <input type="text" name="display_name" class="form-control" value="<?php echo esc_attr($user->display_name); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" class="form-control" value="<?php echo esc_attr($user->user_email); ?>" disabled>
                                    </div>
                                    <div class="form-group">
                                        <label>Company</label>
                                        <input type="text" name="company_name" class="form-control" value="<?php echo esc_attr($company_name); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Website</label>
                                        <input type="url" name="company_website" class="form-control" value="<?php echo esc_attr($company_website); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label>Sponsor Level</label>
                                        <input type="text" class="form-control" value="<?php echo ucfirst($sponsor_level ?: 'Silver'); ?>" disabled>
                                    </div>
                                    <div class="form-group">
                                        <label>Member Since</label>
                                        <input type="text" class="form-control" value="<?php echo esc_attr($sponsor_since ?: date('Y')); ?>" disabled>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-theme">Update Profile</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
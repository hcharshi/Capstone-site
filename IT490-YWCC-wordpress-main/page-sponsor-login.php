<?php
/**
 * Template Name: Sponsor Login
 * Description: Login page for sponsors
 *
 * @package YWCC_Capstone
 */


if (is_user_logged_in()) {
    wp_redirect(home_url('/sponsor-dashboard'));
    exit;
}

// handle login
$login_error = '';
if (isset($_POST['sponsor_login'])) {
    $creds = array(
        'user_login'    => $_POST['username'],
        'user_password' => $_POST['password'],
        'remember'      => isset($_POST['remember'])
    );
    
    $user = wp_signon($creds, false);
    
    if (!is_wp_error($user)) {
        wp_redirect(home_url('/sponsor-dashboard'));
        exit;
    } else {
        $login_error = 'Invalid username or password.';
    }
}

get_header(); ?>

<section id="inner-headline">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="pageTitle">Sponsor Portal Login</h2>
            </div>
        </div>
    </div>
</section>

<section id="content">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="login-box" style="background: #f8f8f8; padding: 40px; margin-top: 40px;">
                    <h3 class="text-center">Sponsor Login</h3>
                    <p class="text-center">Access your sponsor dashboard and exclusive content</p>
                    
                    <?php if ($login_error) : ?>
                        <div class="alert alert-danger">
                            <?php echo esc_html($login_error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post" action="">
                        <div class="form-group">
                            <label for="username">Username or Email</label>
                            <input type="text" name="username" id="username" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="remember" value="1"> Remember Me
                            </label>
                        </div>
                        
                        <button type="submit" name="sponsor_login" class="btn btn-theme btn-block">Login</button>
                    </form>
                    
                    <hr>
                    
                    <div class="text-center">
                        <p>Don't have an account? <a href="<?php echo get_permalink(get_page_by_path('become-sponsor')); ?>">Become a Sponsor</a></p>
                        <p><a href="<?php echo wp_lostpassword_url(); ?>">Forgot your password?</a></p>
                    </div>
                </div>
                
                <div class="sponsor-benefits" style="margin-top: 40px;">
                    <h4 class="text-center">Sponsor Portal Benefits</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="link-list">
                                <li><i class="fa fa-check"></i> Track project progress</li>
                                <li><i class="fa fa-check"></i> Download deliverables</li>
                                
                                <li><i class="fa fa-check"></i> Access exclusive content</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="link-list">
                                <li><i class="fa fa-check"></i> Register for events</li>
                                <li><i class="fa fa-check"></i> Contact your teams</li>
                                <li><i class="fa fa-check"></i> View project reports</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
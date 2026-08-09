<?php
/**
 * Dashboard Panel for Theme Settings
 */

if (!defined('ABSPATH')) {
    exit;
}

// Add menu item
function news_ai_pro_add_admin_menu() {
    add_menu_page(
        esc_html__('News AI Pro', 'news-ai-pro'),
        esc_html__('News AI Pro', 'news-ai-pro'),
        'manage_options',
        'news-ai-pro-dashboard',
        'news_ai_pro_dashboard_page',
        'dashicons-admin-appearance',
        60
    );
    
    add_submenu_page(
        'news-ai-pro-dashboard',
        esc_html__('Dashboard', 'news-ai-pro'),
        esc_html__('Dashboard', 'news-ai-pro'),
        'manage_options',
        'news-ai-pro-dashboard',
        'news_ai_pro_dashboard_page'
    );
    
    add_submenu_page(
        'news-ai-pro-dashboard',
        esc_html__('AI Settings', 'news-ai-pro'),
        esc_html__('AI Settings', 'news-ai-pro'),
        'manage_options',
        'news-ai-pro-ai-settings',
        'news_ai_pro_ai_settings_page'
    );
    
    add_submenu_page(
        'news-ai-pro-dashboard',
        esc_html__('Social Sharing', 'news-ai-pro'),
        esc_html__('Social Sharing', 'news-ai-pro'),
        'manage_options',
        'news-ai-pro-social',
        'news_ai_pro_social_settings_page'
    );
    
    add_submenu_page(
        'news-ai-pro-dashboard',
        esc_html__('Import/Export', 'news-ai-pro'),
        esc_html__('Import/Export', 'news-ai-pro'),
        'manage_options',
        'news-ai-pro-import-export',
        'news_ai_pro_import_export_page'
    );
}
add_action('admin_menu', 'news_ai_pro_add_admin_menu');

// Dashboard Page
function news_ai_pro_dashboard_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('News AI Pro - Dashboard', 'news-ai-pro'); ?></h1>
        
        <div class="news-ai-pro-welcome-panel" style="background: #fff; padding: 20px; margin-top: 20px; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
            <h2><?php esc_html_e('Welcome to News AI Pro Theme', 'news-ai-pro'); ?></h2>
            <p><?php esc_html_e('This is your professional RTL news blog theme with AI integration capabilities.', 'news-ai-pro'); ?></p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px;">
                <div style="background: #f0f6fc; padding: 20px; border-right: 4px solid #1e73be;">
                    <h3><i class="fas fa-palette"></i> <?php esc_html_e('Customize Theme', 'news-ai-pro'); ?></h3>
                    <p><?php esc_html_e('Customize colors, fonts, layouts and more from the WordPress Customizer.', 'news-ai-pro'); ?></p>
                    <a href="<?php echo admin_url('customize.php'); ?>" class="button button-primary"><?php esc_html_e('Open Customizer', 'news-ai-pro'); ?></a>
                </div>
                
                <div style="background: #fcf0f0; padding: 20px; border-right: 4px solid #ff6b6b;">
                    <h3><i class="fas fa-robot"></i> <?php esc_html_e('AI Integration', 'news-ai-pro'); ?></h3>
                    <p><?php esc_html_e('Configure local AI and OmniRoute for content generation.', 'news-ai-pro'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=news-ai-pro-ai-settings'); ?>" class="button button-primary"><?php esc_html_e('AI Settings', 'news-ai-pro'); ?></a>
                </div>
                
                <div style="background: #f0fcf0; padding: 20px; border-right: 4px solid #4CAF50;">
                    <h3><i class="fas fa-share-alt"></i> <?php esc_html_e('Social Sharing', 'news-ai-pro'); ?></h3>
                    <p><?php esc_html_e('Configure social media sharing buttons for your articles.', 'news-ai-pro'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=news-ai-pro-social'); ?>" class="button button-primary"><?php esc_html_e('Social Settings', 'news-ai-pro'); ?></a>
                </div>
                
                <div style="background: #fcfcf0; padding: 20px; border-right: 4px solid #FFC107;">
                    <h3><i class="fas fa-file-import"></i> <?php esc_html_e('Import/Export', 'news-ai-pro'); ?></h3>
                    <p><?php esc_html_e('Backup and restore your theme settings.', 'news-ai-pro'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=news-ai-pro-import-export'); ?>" class="button button-primary"><?php esc_html_e('Manage Settings', 'news-ai-pro'); ?></a>
                </div>
            </div>
            
            <div style="margin-top: 30px;">
                <h3><?php esc_html_e('Theme Features', 'news-ai-pro'); ?></h3>
                <ul style="list-style: disc; margin-right: 20px;">
                    <li><?php esc_html_e('Full RTL support for Persian/Arabic languages', 'news-ai-pro'); ?></li>
                    <li><?php esc_html_e('Typewriter effect in top bar', 'news-ai-pro'); ?></li>
                    <li><?php esc_html_e('AI-powered content generation (Local AI & OmniRoute)', 'news-ai-pro'); ?></li>
                    <li><?php esc_html_e('Image generation for articles', 'news-ai-pro'); ?></li>
                    <li><?php esc_html_e('Social media sharing buttons', 'news-ai-pro'); ?></li>
                    <li><?php esc_html_e('Multiple slider options', 'news-ai-pro'); ?></li>
                    <li><?php esc_html_e('Customizable colors and fonts', 'news-ai-pro'); ?></li>
                    <li><?php esc_html_e('Responsive design', 'news-ai-pro'); ?></li>
                    <li><?php esc_html_e('Modern animations', 'news-ai-pro'); ?></li>
                    <li><?php esc_html_e('SEO optimized', 'news-ai-pro'); ?></li>
                </ul>
            </div>
        </div>
    </div>
    <?php
}

// AI Settings Page
function news_ai_pro_ai_settings_page() {
    // Save settings
    if (isset($_POST['news_ai_pro_save_ai_settings']) && wp_verify_nonce($_POST['news_ai_pro_ai_nonce'], 'news_ai_pro_ai_settings')) {
        update_option('news_ai_pro_local_ai_enabled', isset($_POST['news_ai_pro_local_ai_enabled']) ? 1 : 0);
        update_option('news_ai_pro_local_ai_url', sanitize_text_field($_POST['news_ai_pro_local_ai_url']));
        update_option('news_ai_pro_omniroute_enabled', isset($_POST['news_ai_pro_omniroute_enabled']) ? 1 : 0);
        update_option('news_ai_pro_omniroute_api_key', sanitize_text_field($_POST['news_ai_pro_omniroute_api_key']));
        update_option('news_ai_pro_omniroute_endpoint', sanitize_text_field($_POST['news_ai_pro_omniroute_endpoint']));
        update_option('news_ai_pro_ai_model', sanitize_text_field($_POST['news_ai_pro_ai_model']));
        update_option('news_ai_pro_image_generation_enabled', isset($_POST['news_ai_pro_image_generation_enabled']) ? 1 : 0);
        update_option('news_ai_pro_image_model', sanitize_text_field($_POST['news_ai_pro_image_model']));
        
        echo '<div class="notice notice-success"><p>' . esc_html__('Settings saved successfully!', 'news-ai-pro') . '</p></div>';
    }
    
    $local_ai_enabled = get_option('news_ai_pro_local_ai_enabled', 0);
    $local_ai_url = get_option('news_ai_pro_local_ai_url', 'http://localhost:11434');
    $omniroute_enabled = get_option('news_ai_pro_omniroute_enabled', 0);
    $omniroute_api_key = get_option('news_ai_pro_omniroute_api_key', '');
    $omniroute_endpoint = get_option('news_ai_pro_omniroute_endpoint', 'https://api.omniroute.ai/v1');
    $ai_model = get_option('news_ai_pro_ai_model', 'llama2');
    $image_gen_enabled = get_option('news_ai_pro_image_generation_enabled', 0);
    $image_model = get_option('news_ai_pro_image_model', 'stable-diffusion');
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('AI Settings', 'news-ai-pro'); ?></h1>
        
        <form method="post" action="" style="background: #fff; padding: 20px; margin-top: 20px; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
            <?php wp_nonce_field('news_ai_pro_ai_settings', 'news_ai_pro_ai_nonce'); ?>
            
            <h2><?php esc_html_e('Local AI Configuration', 'news-ai-pro'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Enable Local AI', 'news-ai-pro'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="news_ai_pro_local_ai_enabled" value="1" <?php checked($local_ai_enabled, 1); ?> />
                            <?php esc_html_e('Enable local AI for content generation', 'news-ai-pro'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Local AI URL', 'news-ai-pro'); ?></th>
                    <td>
                        <input type="text" name="news_ai_pro_local_ai_url" value="<?php echo esc_attr($local_ai_url); ?>" class="regular-text" placeholder="http://localhost:11434" />
                        <p class="description"><?php esc_html_e('URL of your local AI server (e.g., Ollama, LM Studio)', 'news-ai-pro'); ?></p>
                    </td>
                </tr>
            </table>
            
            <hr />
            
            <h2><?php esc_html_e('OmniRoute Configuration', 'news-ai-pro'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Enable OmniRoute', 'news-ai-pro'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="news_ai_pro_omniroute_enabled" value="1" <?php checked($omniroute_enabled, 1); ?> />
                            <?php esc_html_e('Enable OmniRoute for content generation', 'news-ai-pro'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('API Key', 'news-ai-pro'); ?></th>
                    <td>
                        <input type="password" name="news_ai_pro_omniroute_api_key" value="<?php echo esc_attr($omniroute_api_key); ?>" class="regular-text" />
                        <p class="description"><?php esc_html_e('Your OmniRoute API key', 'news-ai-pro'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('API Endpoint', 'news-ai-pro'); ?></th>
                    <td>
                        <input type="text" name="news_ai_pro_omniroute_endpoint" value="<?php echo esc_attr($omniroute_endpoint); ?>" class="regular-text" />
                        <p class="description"><?php esc_html_e('OmniRoute API endpoint URL', 'news-ai-pro'); ?></p>
                    </td>
                </tr>
            </table>
            
            <hr />
            
            <h2><?php esc_html_e('AI Model Settings', 'news-ai-pro'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Text Generation Model', 'news-ai-pro'); ?></th>
                    <td>
                        <select name="news_ai_pro_ai_model" class="regular-text">
                            <option value="llama2" <?php selected($ai_model, 'llama2'); ?>>Llama 2</option>
                            <option value="mistral" <?php selected($ai_model, 'mistral'); ?>>Mistral</option>
                            <option value="gpt-3.5-turbo" <?php selected($ai_model, 'gpt-3.5-turbo'); ?>>GPT-3.5 Turbo</option>
                            <option value="gpt-4" <?php selected($ai_model, 'gpt-4'); ?>>GPT-4</option>
                            <option value="claude-3" <?php selected($ai_model, 'claude-3'); ?>>Claude 3</option>
                        </select>
                        <p class="description"><?php esc_html_e('Select AI model for text generation', 'news-ai-pro'); ?></p>
                    </td>
                </tr>
            </table>
            
            <hr />
            
            <h2><?php esc_html_e('Image Generation Settings', 'news-ai-pro'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Enable Image Generation', 'news-ai-pro'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="news_ai_pro_image_generation_enabled" value="1" <?php checked($image_gen_enabled, 1); ?> />
                            <?php esc_html_e('Enable AI image generation for articles', 'news-ai-pro'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Image Model', 'news-ai-pro'); ?></th>
                    <td>
                        <select name="news_ai_pro_image_model" class="regular-text">
                            <option value="stable-diffusion" <?php selected($image_model, 'stable-diffusion'); ?>>Stable Diffusion</option>
                            <option value="dall-e-3" <?php selected($image_model, 'dall-e-3'); ?>>DALL-E 3</option>
                            <option value="midjourney" <?php selected($image_model, 'midjourney'); ?>>Midjourney</option>
                        </select>
                        <p class="description"><?php esc_html_e('Select AI model for image generation', 'news-ai-pro'); ?></p>
                    </td>
                </tr>
            </table>
            
            <?php submit_button(__('Save Settings', 'news-ai-pro')); ?>
        </form>
    </div>
    <?php
}

// Social Sharing Settings Page
function news_ai_pro_social_settings_page() {
    if (isset($_POST['news_ai_pro_save_social_settings']) && wp_verify_nonce($_POST['news_ai_pro_social_nonce'], 'news_ai_pro_social_settings')) {
        update_option('news_ai_pro_enable_social_sharing', isset($_POST['news_ai_pro_enable_social_sharing']) ? 1 : 0);
        update_option('news_ai_pro_show_facebook', isset($_POST['news_ai_pro_show_facebook']) ? 1 : 0);
        update_option('news_ai_pro_show_twitter', isset($_POST['news_ai_pro_show_twitter']) ? 1 : 0);
        update_option('news_ai_pro_show_linkedin', isset($_POST['news_ai_pro_show_linkedin']) ? 1 : 0);
        update_option('news_ai_pro_show_telegram', isset($_POST['news_ai_pro_show_telegram']) ? 1 : 0);
        update_option('news_ai_pro_show_whatsapp', isset($_POST['news_ai_pro_show_whatsapp']) ? 1 : 0);
        update_option('news_ai_pro_facebook_app_id', sanitize_text_field($_POST['news_ai_pro_facebook_app_id']));
        update_option('news_ai_pro_twitter_username', sanitize_text_field($_POST['news_ai_pro_twitter_username']));
        
        echo '<div class="notice notice-success"><p>' . esc_html__('Settings saved successfully!', 'news-ai-pro') . '</p></div>';
    }
    
    $enable_sharing = get_option('news_ai_pro_enable_social_sharing', 1);
    $show_facebook = get_option('news_ai_pro_show_facebook', 1);
    $show_twitter = get_option('news_ai_pro_show_twitter', 1);
    $show_linkedin = get_option('news_ai_pro_show_linkedin', 1);
    $show_telegram = get_option('news_ai_pro_show_telegram', 1);
    $show_whatsapp = get_option('news_ai_pro_show_whatsapp', 1);
    $fb_app_id = get_option('news_ai_pro_facebook_app_id', '');
    $twitter_user = get_option('news_ai_pro_twitter_username', '');
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Social Sharing Settings', 'news-ai-pro'); ?></h1>
        
        <form method="post" action="" style="background: #fff; padding: 20px; margin-top: 20px; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
            <?php wp_nonce_field('news_ai_pro_social_settings', 'news_ai_pro_social_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Enable Social Sharing', 'news-ai-pro'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="news_ai_pro_enable_social_sharing" value="1" <?php checked($enable_sharing, 1); ?> />
                            <?php esc_html_e('Show social sharing buttons on posts', 'news-ai-pro'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Show Facebook', 'news-ai-pro'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="news_ai_pro_show_facebook" value="1" <?php checked($show_facebook, 1); ?> />
                            <?php esc_html_e('Show Facebook share button', 'news-ai-pro'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Show Twitter/X', 'news-ai-pro'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="news_ai_pro_show_twitter" value="1" <?php checked($show_twitter, 1); ?> />
                            <?php esc_html_e('Show Twitter share button', 'news-ai-pro'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Show LinkedIn', 'news-ai-pro'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="news_ai_pro_show_linkedin" value="1" <?php checked($show_linkedin, 1); ?> />
                            <?php esc_html_e('Show LinkedIn share button', 'news-ai-pro'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Show Telegram', 'news-ai-pro'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="news_ai_pro_show_telegram" value="1" <?php checked($show_telegram, 1); ?> />
                            <?php esc_html_e('Show Telegram share button', 'news-ai-pro'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Show WhatsApp', 'news-ai-pro'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="news_ai_pro_show_whatsapp" value="1" <?php checked($show_whatsapp, 1); ?> />
                            <?php esc_html_e('Show WhatsApp share button', 'news-ai-pro'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Facebook App ID', 'news-ai-pro'); ?></th>
                    <td>
                        <input type="text" name="news_ai_pro_facebook_app_id" value="<?php echo esc_attr($fb_app_id); ?>" class="regular-text" />
                        <p class="description"><?php esc_html_e('Your Facebook App ID for sharing', 'news-ai-pro'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Twitter Username', 'news-ai-pro'); ?></th>
                    <td>
                        <input type="text" name="news_ai_pro_twitter_username" value="<?php echo esc_attr($twitter_user); ?>" class="regular-text" placeholder="@username" />
                        <p class="description"><?php esc_html_e('Your Twitter username for via attribution', 'news-ai-pro'); ?></p>
                    </td>
                </tr>
            </table>
            
            <?php submit_button(__('Save Settings', 'news-ai-pro')); ?>
        </form>
    </div>
    <?php
}

// Import/Export Page
function news_ai_pro_import_export_page() {
    // Export settings
    if (isset($_POST['news_ai_pro_export_settings']) && wp_verify_nonce($_POST['news_ai_pro_export_nonce'], 'news_ai_pro_export')) {
        $settings = array(
            'theme_options' => get_theme_mods(),
            'ai_settings' => array(
                'local_ai_enabled' => get_option('news_ai_pro_local_ai_enabled'),
                'local_ai_url' => get_option('news_ai_pro_local_ai_url'),
                'omniroute_enabled' => get_option('news_ai_pro_omniroute_enabled'),
                'omniroute_api_key' => get_option('news_ai_pro_omniroute_api_key'),
                'omniroute_endpoint' => get_option('news_ai_pro_omniroute_endpoint'),
                'ai_model' => get_option('news_ai_pro_ai_model'),
                'image_generation_enabled' => get_option('news_ai_pro_image_generation_enabled'),
                'image_model' => get_option('news_ai_pro_image_model'),
            ),
            'social_settings' => array(
                'enable_social_sharing' => get_option('news_ai_pro_enable_social_sharing'),
                'show_facebook' => get_option('news_ai_pro_show_facebook'),
                'show_twitter' => get_option('news_ai_pro_show_twitter'),
                'show_linkedin' => get_option('news_ai_pro_show_linkedin'),
                'show_telegram' => get_option('news_ai_pro_show_telegram'),
                'show_whatsapp' => get_option('news_ai_pro_show_whatsapp'),
                'facebook_app_id' => get_option('news_ai_pro_facebook_app_id'),
                'twitter_username' => get_option('news_ai_pro_twitter_username'),
            ),
        );
        
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="news-ai-pro-settings-' . date('Y-m-d') . '.json"');
        echo json_encode($settings, JSON_PRETTY_PRINT);
        exit;
    }
    
    // Import settings
    if (isset($_POST['news_ai_pro_import_settings']) && wp_verify_nonce($_POST['news_ai_pro_import_nonce'], 'news_ai_pro_import')) {
        if (!empty($_FILES['import_file']['tmp_name'])) {
            $file_content = file_get_contents($_FILES['import_file']['tmp_name']);
            $settings = json_decode($file_content, true);
            
            if ($settings) {
                // Import theme mods
                if (isset($settings['theme_options'])) {
                    foreach ($settings['theme_options'] as $mod => $value) {
                        set_theme_mod($mod, $value);
                    }
                }
                
                // Import AI settings
                if (isset($settings['ai_settings'])) {
                    foreach ($settings['ai_settings'] as $option => $value) {
                        update_option('news_ai_pro_' . $option, $value);
                    }
                }
                
                // Import social settings
                if (isset($settings['social_settings'])) {
                    foreach ($settings['social_settings'] as $option => $value) {
                        update_option('news_ai_pro_' . $option, $value);
                    }
                }
                
                echo '<div class="notice notice-success"><p>' . esc_html__('Settings imported successfully!', 'news-ai-pro') . '</p></div>';
            } else {
                echo '<div class="notice notice-error"><p>' . esc_html__('Invalid settings file.', 'news-ai-pro') . '</p></div>';
            }
        }
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Import/Export Settings', 'news-ai-pro'); ?></h1>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
            <!-- Export -->
            <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
                <h2><?php esc_html_e('Export Settings', 'news-ai-pro'); ?></h2>
                <p><?php esc_html_e('Download all your theme settings as a JSON file.', 'news-ai-pro'); ?></p>
                <form method="post">
                    <?php wp_nonce_field('news_ai_pro_export', 'news_ai_pro_export_nonce'); ?>
                    <button type="submit" name="news_ai_pro_export_settings" class="button button-primary">
                        <i class="fas fa-download"></i> <?php esc_html_e('Download Settings', 'news-ai-pro'); ?>
                    </button>
                </form>
            </div>
            
            <!-- Import -->
            <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
                <h2><?php esc_html_e('Import Settings', 'news-ai-pro'); ?></h2>
                <p><?php esc_html_e('Upload a JSON file to restore your theme settings.', 'news-ai-pro'); ?></p>
                <form method="post" enctype="multipart/form-data">
                    <?php wp_nonce_field('news_ai_pro_import', 'news_ai_pro_import_nonce'); ?>
                    <input type="file" name="import_file" accept=".json" required />
                    <br /><br />
                    <button type="submit" name="news_ai_pro_import_settings" class="button button-primary">
                        <i class="fas fa-upload"></i> <?php esc_html_e('Upload Settings', 'news-ai-pro'); ?>
                    </button>
                </form>
            </div>
        </div>
        
        <div style="background: #fff; padding: 20px; margin-top: 20px; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
            <h2><?php esc_html_e('Reset Settings', 'news-ai-pro'); ?></h2>
            <p><?php esc_html_e('Reset all theme settings to default values.', 'news-ai-pro'); ?></p>
            <button type="button" class="button" onclick="if(confirm('<?php esc_html_e('Are you sure? This cannot be undone.', 'news-ai-pro'); ?>')) { window.location.href = '<?php echo admin_url('admin-post.php?action=news_ai_pro_reset_settings&nonce=' . wp_create_nonce('news_ai_pro_reset')); ?>'; }">
                <i class="fas fa-trash"></i> <?php esc_html_e('Reset All Settings', 'news-ai-pro'); ?>
            </button>
        </div>
    </div>
    <?php
}

// Handle reset action
function news_ai_pro_reset_settings() {
    if (!current_user_can('manage_options') || !wp_verify_nonce($_GET['nonce'], 'news_ai_pro_reset')) {
        wp_die(esc_html__('Unauthorized', 'news-ai-pro'));
    }
    
    // Remove all theme mods
    remove_theme_mods();
    
    // Delete all AI options
    delete_option('news_ai_pro_local_ai_enabled');
    delete_option('news_ai_pro_local_ai_url');
    delete_option('news_ai_pro_omniroute_enabled');
    delete_option('news_ai_pro_omniroute_api_key');
    delete_option('news_ai_pro_omniroute_endpoint');
    delete_option('news_ai_pro_ai_model');
    delete_option('news_ai_pro_image_generation_enabled');
    delete_option('news_ai_pro_image_model');
    
    // Delete all social options
    delete_option('news_ai_pro_enable_social_sharing');
    delete_option('news_ai_pro_show_facebook');
    delete_option('news_ai_pro_show_twitter');
    delete_option('news_ai_pro_show_linkedin');
    delete_option('news_ai_pro_show_telegram');
    delete_option('news_ai_pro_show_whatsapp');
    delete_option('news_ai_pro_facebook_app_id');
    delete_option('news_ai_pro_twitter_username');
    
    wp_redirect(admin_url('admin.php?page=news-ai-pro-dashboard&reset=success'));
    exit;
}
add_action('admin_post_news_ai_pro_reset_settings', 'news_ai_pro_reset_settings');

<?php
/**
 * WordPress Widget for LumaLeasing
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/includes
 */

class LumaLeasing_Widget extends WP_Widget {

    /**
     * Register widget with WordPress.
     */
    public function __construct() {
        parent::__construct(
            'lumaleasing_widget',
            esc_html__('LumaLeasing AI Chat', 'lumaleasing'),
            array(
                'description' => esc_html__('Display AI assistant chat trigger in your sidebar', 'lumaleasing'),
                'classname'   => 'lumaleasing-sidebar-widget',
            )
        );
    }

    /**
     * Front-end display of widget.
     *
     * @param array $args     Widget arguments.
     * @param array $instance Saved values from database.
     */
    public function widget($args, $instance) {
        $api_key = get_option('lumaleasing_api_key', '');
        
        // Don't display if no API key
        if (empty($api_key)) {
            return;
        }

        $title = !empty($instance['title']) ? $instance['title'] : esc_html__('Need Help?', 'lumaleasing');
        $title = apply_filters('widget_title', $title, $instance, $this->id_base);

        $description = !empty($instance['description']) 
            ? $instance['description'] 
            : esc_html__('Chat with our AI assistant', 'lumaleasing');

        $button_text = !empty($instance['button_text']) 
            ? $instance['button_text'] 
            : esc_html__('Start Chat', 'lumaleasing');

        echo $args['before_widget'];
        
        if ($title) {
            echo $args['before_title'] . $title . $args['after_title'];
        }

        ?>
        <div class="lumaleasing-widget-content">
            <p><?php echo esc_html($description); ?></p>
            <button 
                class="lumaleasing-open-button" 
                onclick="if(window.lumaleasing) { lumaleasing('open'); }"
                style="
                    background: #6366f1;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-size: 14px;
                    font-weight: 500;
                    width: 100%;
                    transition: background 0.2s;
                "
                onmouseover="this.style.background='#4f46e5'"
                onmouseout="this.style.background='#6366f1'"
            >
                <?php echo esc_html($button_text); ?>
            </button>
        </div>
        <?php

        echo $args['after_widget'];
    }

    /**
     * Back-end widget form.
     *
     * @param array $instance Previously saved values from database.
     */
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : esc_html__('Need Help?', 'lumaleasing');
        $description = !empty($instance['description']) ? $instance['description'] : esc_html__('Chat with our AI assistant', 'lumaleasing');
        $button_text = !empty($instance['button_text']) ? $instance['button_text'] : esc_html__('Start Chat', 'lumaleasing');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php esc_attr_e('Title:', 'lumaleasing'); ?>
            </label>
            <input 
                class="widefat" 
                id="<?php echo esc_attr($this->get_field_id('title')); ?>" 
                name="<?php echo esc_attr($this->get_field_name('title')); ?>" 
                type="text" 
                value="<?php echo esc_attr($title); ?>"
            >
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('description')); ?>">
                <?php esc_attr_e('Description:', 'lumaleasing'); ?>
            </label>
            <textarea 
                class="widefat" 
                id="<?php echo esc_attr($this->get_field_id('description')); ?>" 
                name="<?php echo esc_attr($this->get_field_name('description')); ?>" 
                rows="3"
            ><?php echo esc_textarea($description); ?></textarea>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('button_text')); ?>">
                <?php esc_attr_e('Button Text:', 'lumaleasing'); ?>
            </label>
            <input 
                class="widefat" 
                id="<?php echo esc_attr($this->get_field_id('button_text')); ?>" 
                name="<?php echo esc_attr($this->get_field_name('button_text')); ?>" 
                type="text" 
                value="<?php echo esc_attr($button_text); ?>"
            >
        </p>
        <?php
    }

    /**
     * Sanitize widget form values as they are saved.
     *
     * @param array $new_instance Values just sent to be saved.
     * @param array $old_instance Previously saved values from database.
     * @return array Updated safe values to be saved.
     */
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['description'] = (!empty($new_instance['description'])) ? sanitize_text_field($new_instance['description']) : '';
        $instance['button_text'] = (!empty($new_instance['button_text'])) ? sanitize_text_field($new_instance['button_text']) : '';

        return $instance;
    }
}





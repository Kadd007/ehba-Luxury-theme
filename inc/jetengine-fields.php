<?php
/**
 * JetEngine field documentation and recommended meta mappings for EHBA
 *
 * This file is documentation for developers/admins and also provides
 * a PHP array that other modules can reference when needed.
 *
 * Use JetEngine to create meta boxes that match the keys below. The theme
 * registers REST-visible meta keys as fallbacks.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

return array(
    'services' => array(
        'post_type' => 'ehba_service',
        'meta' => array(
            'service_price' => 'Text (e.g. M500)',
            'service_duration' => 'Text (e.g. 2 hours)',
            'service_booking_link' => 'URL (Amelia booking link)',
            '_ehba_amelia_service_id' => 'Number (Amelia service ID)',
            'service_featured' => 'Switcher (1/0)',
            'service_gallery' => 'Gallery (multiple images)',
            'service_short_description' => 'Textarea',
            'service_requirements' => 'Textarea',
            'related_courses' => 'Post Select (courses)',
            'related_products' => 'Post Select (products)',
            'related_gallery' => 'Post Select (gallery)',
        ),
        'taxonomies' => array( 'service_category', 'service_audience' ),
    ),

    'instructors' => array(
        'post_type' => 'ehba_instructor',
        'meta' => array(
            'instructor_position' => 'Text',
            'years_experience' => 'Text/Number',
            'certifications' => 'Textarea/Repeater',
            'instagram_url' => 'URL',
            'facebook_url' => 'URL',
            'linkedin_url' => 'URL',
            'featured_instructor' => 'Switcher (1/0)',
        ),
        'taxonomies' => array( 'instructor_specialty' ),
    ),

    'testimonials' => array(
        'post_type' => 'ehba_testimonial',
        'meta' => array(
            'client_name' => 'Text',
            'client_photo' => 'Image',
            'rating' => 'Number (1-5)',
            'service_or_course' => 'Post Select (service or course)',
            'testimonial_text' => 'Textarea',
            'featured_testimonial' => 'Switcher (1/0)',
        ),
        'taxonomies' => array( 'testimonial_type' ),
    ),

    'gallery' => array(
        'post_type' => 'ehba_gallery',
        'meta' => array(
            'gallery_images' => 'Gallery',
            'gallery_video_url' => 'URL',
            'gallery_featured' => 'Switcher (1/0)',
            'gallery_description' => 'Textarea',
        ),
        'taxonomies' => array( 'gallery_category' ),
    ),

    'course_extensions' => array(
        'post_type' => "courses (Tutor LMS)",
        'meta' => array(
            'course_level' => 'Select (Beginner, Intermediate, Advanced)',
            'course_duration' => 'Text',
            'course_certificate' => 'Text / File',
            'course_certificate_name' => 'Text',
            'course_learning_outcomes' => 'Repeater (outcome item)',
            'course_requirements' => 'Repeater (requirement item)',
            'course_tools_required' => 'Repeater (tool item)',
            'course_featured' => 'Switcher (1/0)',
            'course_category' => 'Taxonomy / Select',
            'related_services' => 'Post Select (services)',
            'related_products' => 'Post Select (products)',
            'related_instructors' => 'Post Select (instructors)',
        ),
    ),
);

?>
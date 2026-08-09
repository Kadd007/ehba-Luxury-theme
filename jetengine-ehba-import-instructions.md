# EHBA JetEngine Import Instructions

This theme includes `jetengine-ehba-meta-boxes.json` with the recommended JetEngine meta box definitions for EHBA Custom Post Types and Tutor LMS course extensions.

## What is included

- `EHBA Service Details` meta box for `ehba_service`
- `EHBA Instructor Profile` meta box for `ehba_instructor`
- `EHBA Testimonial Details` meta box for `ehba_testimonial`
- `EHBA Gallery Details` meta box for `ehba_gallery`
- `EHBA Course Extensions` meta box for Tutor LMS course post types (`courses` and `tutor_course`)
- Taxonomy definitions for:
  - `service_category`
  - `service_audience`
  - `instructor_specialty`
  - `testimonial_type`
  - `gallery_category`

## How to import

1. Install and activate JetEngine.
2. In WordPress admin, open JetEngine > Import/Export.
3. Use the import function and select `jetengine-ehba-meta-boxes.json`.
4. If JetEngine prompts for import type, import meta boxes and taxonomies.
5. Verify that the EHBA custom post types exist and are registered by the theme before saving the imported meta boxes.

## Recommended field mapping

The theme reads the following meta keys for content and display:

- `service_price`
- `service_duration`
- `service_booking_link`
- `service_featured`
- `service_gallery`
- `service_short_description`
- `service_requirements`
- `instructor_position`
- `years_experience`
- `certifications`
- `instagram_url`
- `facebook_url`
- `linkedin_url`
- `featured_instructor`
- `client_name`
- `client_photo`
- `rating`
- `service_or_course`
- `testimonial_text`
- `featured_testimonial`
- `gallery_images`
- `gallery_video_url`
- `gallery_featured`
- `gallery_description`
- `course_level`
- `course_duration`
- `course_certificate`
- `course_certificate_name`
- `course_learning_outcomes`
- `course_requirements`
- `course_tools_required`
- `course_featured`
- `course_category`

## Notes

- The theme registers REST-visible fallback meta keys, but JetEngine provides the admin editor UI.
- If JetEngine import does not accept this JSON directly, use it as a field definition reference when creating the meta boxes manually.
- Confirm the course post type name on your installation (`courses` or `tutor_course`) and make sure the `EHBA Course Extensions` meta box is attached accordingly.
- The theme also provides dashboard routes at `/student-dashboard/` and `/instructor-dashboard/` for logged-in learners and instructors.

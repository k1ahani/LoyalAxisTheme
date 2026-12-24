# Course pages

A product linked to a published course in the LMS module of la24core gets the course page
(`template-parts/course.php`) in place of the product page. Other products are not affected. The setting
`course_page` turns it off.

## Link a product to a course

1. Create the course, its chapters and lessons in the LMS and publish them.
2. On the **Products** tab of the course, add the product. Set the days of access, or leave the field empty for
   permanent access. The variations of a variable product can be added one by one.

The sample products of the website template "Online courses" have no course. They show the normal product
page until you link one.

## What the page shows

- Published chapters and lessons, in the order set in the LMS. Chapters without a published lesson are left out.
- Lessons marked as free. A text lesson or an unencrypted file opens in a window on the page; an
  encrypted lesson is labeled "Free in the player".
- For a signed-in student with access: progress, finished lessons and the end date of the access.
- Player downloads set in the LMS, the website address to enter in the player, and the instructor.

The page has `Course` structured data.

## Filters

The theme asks for course data with these filters, so another LMS can answer them too.

| Filter | Arguments | Answer |
|---|---|---|
| `loyalaxis_courses` | `$courses`, `$product` | List of courses |
| `loyalaxis_course_totals` | `$totals`, `$product_id` | `lessons`, `duration` in seconds, for product cards |
| `loyalaxis_course_player` | `$player` | `apps`: `platform`, `label`, `links`; `site`: address to enter in the player; `activation`: address of the activation page |
| `loyalaxis_course_preview` | `$preview`, `$lesson_id` | `title`, `type`, `html`, `url`; empty when the lesson is not free |

A course:

| Key | Content |
|---|---|
| `id`, `title`, `description`, `cover_id` | `cover_id` is an attachment |
| `chapters` | `id`, `title`, `duration`, `lessons` |
| `lessons`, `duration`, `types` | Totals; `types` counts the lessons of each type |
| `access_days` | 0: no limit. `null`: the variations differ |
| `certificate` | Whether the course ends with a certificate |
| `instructor` | `name`, `about`, `center`, `image` |
| `enrolled`, `expires`, `progress` | For the current user |

A lesson has `id`, `title`, `type`, `duration`, `done` and `free`: empty, `web` (opens on the page) or
`app` (opens in the player).

Free lessons are read from `loyalaxis/v1/course-preview?lesson=<id>`, which returns 404 for every lesson that
is not free on the web.

## Sections

`course-hero`, `courses`, `course-focus`, `course-player` and `learning-path` are in `inc/Sections/`. Their
styles and script are `assets/css/courses.css` and `assets/js/courses.js`, loaded only on pages that use them.

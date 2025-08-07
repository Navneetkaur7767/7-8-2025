<?php
function my_custom_theme_menus()
    {
    // <!-- *Register navigation menus uses wp_nav_menu in five places. -->
    register_nav_menus(array(
        'menu-1' => __('Primary Menu', 'my-custom-theme'),
        'menu-2' => __('Footer Menu', 'my-custom-theme'),
    ));
    }
add_action('init', 'my_custom_theme_menus');
/*
 * Register the side bar (they are like widgets)
 */
function my_custom_theme_sidebar()
    {
    register_sidebar(
        array(
            'name' => __('Primary-sidebar', 'my-custom-theme'),
            'id' => 'sidebar-1',

        )
    );
    }

add_action('widgets_init', 'my_custom_theme_sidebar');
/*
 * Register the featured image (we need to tell the theme support featured images)
 */
add_theme_support('post-thumbnails');

// add image size
add_image_size('my-custom-image-size', 640, 999);


/*
 * adding the custom css
 */
function my_custom_theme_enqueue()
    {

    wp_enqueue_style('custom_style', get_template_directory_uri() . '/assets/css/style.css');
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.CSS');
    wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array(), "", true);

    wp_enqueue_style('my-custom-theme-style', get_stylesheet_uri());
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css');

    }
add_action('wp_enqueue_scripts', 'my_custom_theme_enqueue');


/*
 * support for the title tag it will show the title tag
 */
add_theme_support('title-tag');

/*
 * support for custom logo
 */
$logo_width = 120;
$logo_height = 90;
add_theme_support(
    'custom-logo',
    array(
        'height' => $logo_height,
        'width' => $logo_width,
        'flex-height' => true,
        'flex-width' => true,
    )
);

/*
 * How to create custom post types for product and taxanomies
 */
function create_custom_post_type()
    {
    register_post_type(
        'product',
        array(
            'labels' => array(
                'name' => __('Products'),
                'singular_name' => __('Product')
            ),
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'products'),
            // 'label'               => __( 'movies', 'twentytwentyone' ),
            // 'description'         => __( 'Movie news and reviews', 'twentytwentyone' ),
            // 'labels'              => $labels,
            // // Features this CPT supports in Post Editor
            'supports' => array('title', 'editor', 'comments', 'revisions', 'custom-fields', ),
            // // You can associate this CPT with a taxonomy or custom taxonomy. 
            // 'taxonomies'          => array( 'genre'),
            // /* A hierarchical CPT is like Pages and can have
            // * Parent and child items. A non-hierarchical CPT
            // * is like Posts.
            // */
            'hierarchical' => true,
            // 'public'              => true,
            'show_ui' => true,
            'show_in_menu' => true,
            // 'show_in_nav_menus'   => true,
            // 'show_in_admin_bar'   => true,
            // 'menu_position'       => 5,
            // 'can_export'          => true,
            // 'has_archive'         => true,
            // 'exclude_from_search' => false,
            // 'publicly_queryable'  => true,
            'capability_type' => 'post',
            // 'show_in_rest' => true,

        )
    );
    }
// add_action('init', 'create_custom_post_type');

function create_custom_taxonomy()
    {
    register_taxonomy(
        'genre',
        'product',
        array(
            'label' => __('Genre'),
            'rewrite' => array('slug' => 'genre'),
            'hierarchical' => true,

        )
    );
    }
// add_action('init', 'create_custom_taxonomy');
/*
 * Creating a function to create our CPT for movies
 */

function custom_post_type()
    {

    // Set UI labels for Custom Post Type
    $labels = array(
        'name' => _x('Movies', 'Post Type General Name', 'twentytwentyone'),
        'singular_name' => _x('Movie', 'Post Type Singular Name', 'twentytwentyone'),
        'menu_name' => __('Movies', 'twentytwentyone'),
        'parent_item_colon' => __('Parent Movie', 'twentytwentyone'),
        'all_items' => __('All Movies', 'twentytwentyone'),
        'view_item' => __('View Movie', 'twentytwentyone'),
        'add_new_item' => __('Add New Movie', 'twentytwentyone'),
        'add_new' => __('Add New', 'twentytwentyone'),
        'edit_item' => __('Edit Movie', 'twentytwentyone'),
        'update_item' => __('Update Movie', 'twentytwentyone'),
        'search_items' => __('Search Movie', 'twentytwentyone'),
        'not_found' => __('Not Found', 'twentytwentyone'),
        'not_found_in_trash' => __('Not found in Trash', 'twentytwentyone'),
    );

    // Set other options for Custom Post Type

    $args = array(
        'label' => __('movies', 'twentytwentyone'),
        'description' => __('Movie news and reviews', 'twentytwentyone'),
        'labels' => $labels,
        // Features this CPT supports in Post Editor
        'supports' => array('title', 'editor', 'excerpt', 'author', 'thumbnail', 'comments', 'revisions', 'custom-fields', ),
        // You can associate this CPT with a taxonomy or custom taxonomy. 
        'taxonomies' => array('genre'),
        /* A hierarchical CPT is like Pages and can have
         * Parent and child items. A non-hierarchical CPT
         * is like Posts.
         */
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'show_in_admin_bar' => true,
        'menu_position' => 5,
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true,

    );

    // Registering your Custom Post Type
    register_post_type('movies', $args);

    }

/* Hook into the 'init' action so that the function
 * Containing our post type registration is not 
 * unnecessarily executed. 
 */

add_action('init', 'custom_post_type', 0);
function custom_taxonomy_movies()
    {
    register_taxonomy(
        'genre',
        'Movies',
        array(
            'label' => __('Genre'),
            'rewrite' => array('slug' => 'genre'),
            'hierarchical' => true,
        )
    );
    }
add_action('init', 'create_custom_taxonomy');
/*
 * crearted custom post type news with taxanomy
 */
// adding new post type
function create_custom_post_type_news()
    {
    register_post_type(
        'news',
        array(
            'labels' => array(
                'name' => __('News'),
                'singular_name' => __('News')
            ),
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'news'),
        )
    );
    }
add_action('init', 'create_custom_post_type_news');

function create_custom_taxonomy_news()
    {
    register_taxonomy(
        'local',
        'news',
        array(
            'label' => __('Local'),
            'rewrite' => array('slug' => 'local'),
            'hierarchical' => true,
        )
    );
    register_taxonomy(
        'national',
        'news',
        array(
            'label' => __('National'),
            'description' => ('For all National Tags'),
            'rewrite' => array('slug' => 'national'),
            'hierarchical' => false,
            'show_ui' => true,
            'hierarchical' => false,
            // 'public'              => true,
            // 'show_ui'             => true,
            // 'show_in_menu'        => true,
            // 'show_in_nav_menus'   => false,
            // 'show_in_admin_bar'   => false,
            // // 'menu_position'       => 5,
            // 'can_export'          => true,
            // 'has_archive'         => true,
            // 'exclude_from_search' => false,
            // 'publicly_queryable'  => true,
            // 'capability_type'     => 'post',
            // 'show_in_rest' => true,
        )
    );
    }
add_action('init', 'create_custom_taxonomy_news');
/*
 * function to render latest post
 */
function render_my_latest_post($attr)
    {


    return "current time" . date("Y-m-d H:i:s");

    }
add_shortcode('my-latest-post', "render_my_latest_post");
/*
 * my practise function 
 */
function my_theme_messages()
    {

    // Things that you want to do.
    $message = 'Hello world!';

    // Output needs to be return
    return $message;
    }
// register shortcode

add_shortcode('greeting', 'my_theme_messages');


function my_form_code()
    {
    ob_start();
    ?>
    <div class="custom-form-mydata">

        <form method="post" action="">
            <h2 class="text-center">Events</h2>
            <div class="form-group">
                <label for="event-title">Event Title</label>
                <input type="text" class="form-control" id="event-title" aria-describedby="event-title"
                  placeholder="Event Title" value="">
            </div>
            <div class="form-group">
                <label for="start-date">Start Date</label>
                <input type="date" class="form-control" id=" event-start-date" placeholder="Start Date" value="">
            </div>
            <div class="form-group">
                <label for="end-date">End Date</label>
                <input type="date" class="form-control" id=" event-end-date" placeholder="End Date" value="">
            </div>
            <div class="fetch-link">
                <a href="" class="" title="Fetch">Fetch</a>
            </div>
        </form>
    </div>

    <?php
    return ob_get_clean();

    }
add_shortcode('my-form', 'my_form_code');


// Reference function for wpdp
// function save_event_form_data(){
//     if(isset($_POST['action']) && $_POST['action']=='create-event'){
//         global $wpdb;
//         $wpdb->insert("wp_event",array("event_title"=>$_POST['event-title'],"startdate"=>$_POST['start-date']));

//         $wpdb->get_results("select * from wp_event where id=1 limit 1");

//         $wpdb->update("wp_event",array("event_title"=>$_POST['event-title'],"startdate"=>$_POST['start-date']),array("id"=>"1"));
//         $wpdb->query("insert table `");
//     }
// }
// add_action("init","save_event_form_data");


/*
 * Save event Data 
 */
function save_event_data()
    {

    if (isset($_POST['action']) && $_POST['action'] == 'create-event') {
        global $wpdb;
        $wpdb->insert('wp_events', array('event_title' => $_POST['event-title'], 'startdate' => $_POST['start-date'], 'enddate' => $_POST['end-date']));
        }
    }
add_action('init', 'save_event_data');


// function show_event_data()
// {
//     if(isset($_POST['action']) && $_POST['action'] == 'show-event' )
//     {
//         global $wpdb;
//         $wpdb->update('wp_events',array('event_title'=>$_POST['event-title'],'startdate'=>$_POST['start-date'],'enddate'=>$_POST['end-date']),array('id'=>''));

//     }
// }
// add_action('init','show_event_data');

function update_event_data()
    {
    if (isset($_POST['action']) && $_POST['action'] == 'update-events') {
        global $wpdb;
        $wpdb->update('wp_events', array('event_title' => $_POST['event-title'], 'startdate' => $_POST['start-date'], 'enddate' => $_POST['end-date']), array('id' => '1'));

        }
    }
add_action('init', 'update_event_data');
function delete_event_data()
    {
    global $wpdb;
    $wpdb->delete('wp_events', array('id' => ''));

    }
add_action('init', 'delete_event_data');
// Shortcode For Calender
function restrict_calendar_page_to_logged_in_users()
    {
    if (!is_user_logged_in() && is_page('calendar-2')) {
        // Check if current page uses the calendar shortcode
        global $post;
        if (has_shortcode($post->post_content, 'my-calendar')) {
            wp_redirect('http://localhost/navneet-xamp-projects/wordpress/login-page/');
            exit;
            }
        }
    }
add_action('template_redirect', 'restrict_calendar_page_to_logged_in_users');
function render_my_custom_calendar($attr)
    {
    // if (!is_user_logged_in()) {
    //     // Get login URL with redirect back to current page after login
    //     $redirect_url = wp_login_url(get_permalink());
    //     wp_redirect($redirect_url);
    //     exit;
    //     }
    ob_start();
    ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css"
      href="<?php echo get_template_directory_uri(); ?>/assets/css/calendar/style_trial.css">

    <?php // Get the current month and year or use the provided month and year from the URL
        $rawmonth = $_GET['month'] ?? date('n');
        $rawyear = $_GET['year'] ?? date('Y');

        // Validate that both are numeric
// Initialize error
        $invalid_error = null;

        // Validate numeric input
        if (!is_numeric($rawmonth) || !is_numeric($rawyear)) {
            $invalid_error = "Error: Month and year must be numeric.";
            $month = date('n');
            $year = date('Y');
            } else {
            // Convert to integer only after confirming they are numeric
            $month = (int) $rawmonth;
            $year = (int) $rawyear;

            // logic for invalid month
            if ($month < 1 || $month > 12) {
                $invalid_error = "Error: Invalid month selected. Select range 1–12.";
                // fallback to current month to prevent fatal error so that there and current dates and year remain selected
                $month = date('n');
                $year = date('Y');
                }
            //  logic for invalid year range
            elseif ($year < 2005 || $year > 2045) {
                $invalid_error = "Error: Year must be between 2005 and 2045.";
                $month = date('n');
                $year = date('Y');
                }
            }

        // PHP section: Prepare dates and variables
// it calculate days in month 
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        //it converts english output to number
        $firstDayOfMonth = strtotime("$year-$month-01");

        //its tell on that 2025-2-1 was which day of the week 
        $firstDayOfWeek = date('w', $firstDayOfMonth);
        // Create an array of days of the week
    
        $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

        // function to get just weeks structure in an array 
        function getWeeks($year, $month)
            {
            $weeks = [];
            $currentWeek = [];

            // it calculate days in month 
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

            //it converts english output to number
            $firstDayOfMonth = strtotime("$year-$month-01");

            //its tell on that 2025-2-1 was which day of the week 
            $firstDayOfWeek = date('w', $firstDayOfMonth);

            // Add previous month dates to fill first week
            if ($firstDayOfWeek > 0) {
                for ($i = $firstDayOfWeek; $i > 0; $i--) {
                    $prevDate = date('Y-m-d', strtotime("$year-$month-01 -$i days"));
                    $currentWeek[] = $prevDate;
                    }
                }

            // Fill current month
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                $currentWeek[] = $date;

                if (count($currentWeek) == 7) {
                    $weeks[] = $currentWeek;
                    $currentWeek = [];
                    }
                }

            // Fill last week with next month days if needed
            if (!empty($currentWeek)) {
                $lastDate = end($currentWeek);
                $daysToAdd = 7 - count($currentWeek);
                for ($i = 1; $i <= $daysToAdd; $i++) {
                    $nextDate = date('Y-m-d', strtotime("$lastDate +$i days"));
                    $currentWeek[] = $nextDate;
                    }
                $weeks[] = $currentWeek;
                }

            return $weeks;
            }


        // Determine navigation months
        $prevMonth = $month == 1 ? 12 : $month - 1;
        $prevYear = $month == 1 ? $year - 1 : $year;
        $nextMonth = $month == 12 ? 1 : $month + 1;
        $nextYear = $month == 12 ? $year + 1 : $year;

        $daysInPrevMonth = cal_days_in_month(CAL_GREGORIAN, $prevMonth, $prevYear);

        // Logic Get all events for the selected month
        $monthStart = "$year-$month-01";
        $monthEnd = date("Y-m-t", strtotime($monthStart));

        $user_id = "";
        if (is_user_logged_in()) {
            $user_id = get_current_user_id();
            // print_r($user_id);
    
            }

        global $wpdb;
        $results = $wpdb->get_results("SELECT * from wp_events WHERE (startdate BETWEEN '$monthStart' AND '$monthEnd') AND (user_id = $user_id)", ARRAY_A);
        // print_r($results);
        // die;
    

        $eventsByDate = [];
        if ($results) {
            foreach ($results as $row) {
                // print_r($row);
    
                $start = new DateTime($row['startdate']);
                $end = isset($row['enddate']) && $row['enddate'] ? new DateTime($row['enddate']) : clone $start;

                // Loop over all dates the event spans
                for ($date = clone $start; $date <= $end; $date->modify('+1 day')) {
                    $dateStr = $date->format('Y-m-d');
                    if (!isset($eventsByDate[$dateStr])) {
                        $eventsByDate[$dateStr] = [];
                        }
                    $eventsByDate[$dateStr][$row['id']] = $row;
                    }

                }
            }

        ; ?>

    <section class="cal-section">
        <div class="container">
            <div class="cal-outer">
                <h1 class="text-center calendar-full-name-wrap">Calendar for <?= date('F Y', $firstDayOfMonth) ?></h1>

                <?php if ($invalid_error): ?>
                    <div class="error-message text-danger text-center my-2 fw-bold">
                        <?= htmlspecialchars($invalid_error) ?>
                    </div>
                <?php endif; ?>

                <!-- to show the name of month and year -->
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-5 month-name-wrap">
                        <h4><?= date('F Y', $firstDayOfMonth) ?></h4>
                    </div>


                    <!-- Form date selection auto like year and month by scrolling-->
                    <form method="GET" class=" col-5 d-flex gap-2 align-items-center">
                        <!-- month selection dropdown-->
                        <select name="c_month" id="c_month" class="form-select" style="width: auto;">
                            <!--loop for month-->
                            <option value=""> select month </option>
                            <?php

                            for ($m = 1; $m <= 12; $m++) {
                                // we will check if selected month is equal to the loop in current month 
                                // $selected = ($m == $month) ? "selected" : "";
                                echo "<option value='$m'>" . date('M', mktime(0, 0, 0, $m, 10)) . "</option>";
                                }
                            ?>
                        </select>
                        <select name="c_year" class="form-select" id="c_year" style="width: auto;" size="1">
                            <option value=""> select Year </option>
                            <?php
                            $currentYear = date('Y');
                            // we are making dropdown of year 20 month before and after
                            for ($y = $currentYear - 20; $y <= $currentYear + 20; $y++) {
                                // $selected = ($y == $year) ? "selected" : "";
                                echo "<option value='$y'>$y</option>";
                                }
                            ?>
                        </select>

                        <button type="submit" class="btn btn-primary btn-sm calender-btn-select">select</button>

                    </form>

                    <!-- it will put into the query previous month and year -->
                    <div class="col-2 text-end d-flex justify-content-end gap-2">
                        <a class="previous-month-btn" href="?month=<?= $prevMonth ?>&year=<?= $prevYear ?>">
                            <i class="bi bi-chevron-up" style="font-size: 40px; color: black;"></i>
                        </a>
                        <a class="next-month-btn" href="?month=<?= $nextMonth ?>&year=<?= $nextYear ?>">
                            <i class="bi bi-chevron-down" style="font-size: 40px; color: black;"></i>
                        </a>
                    </div>

                </div>
                <div class="calender-wrap">
                    <table class="table table-bordered w-100 table-fixed head-table">
                        <thead>
                            <tr>
                                <!-- first show the days of week with loop -->
                                <?php foreach ($daysOfWeek as $day): ?>
                                    <th style="background-color: antiquewhite;"><?= htmlspecialchars($day) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                    </table>

                    <!-- calender body seperate table-->
                    <!-- Weeks container -->
                    <div class="calendar-container">

                        <!-- here we are actualy using the function -->
                        <?php
                        $weeks = getWeeks($year, $month);
                        foreach ($weeks as $weekNumber => $weekDays): ?>

                            <div class="calendar-row" id="week-<?= $weekNumber ?>" style="position: relative;">
                                <!-- Week days table -->
                                <table class="calendar-table table table-bordered table-fixed w-100 body-table">
                                    <tbody>
                                        <tr>
                                            <?php foreach ($weekDays as $fullDate):
                                                $day = date('j', strtotime($fullDate));
                                                $isToday = ($fullDate === date('Y-m-d'));
                                                $dayOfWeek = date('w', strtotime($fullDate));
                                                $style = "";
                                                $isCurrentMonth = (int) date('n', strtotime($fullDate)) === $month;
                                                if (!$isCurrentMonth) {
                                                    $style .= "color: #ccc;";
                                                    } elseif ($dayOfWeek == 0 || $dayOfWeek == 6) {
                                                    $style = $isToday ? "background-color: #ffeb3b; color: #000;" : "background-color: #f2f2f2; color: #ff0000;";
                                                    }
                                                $class = $isToday ? "today" : "";
                                                ?>

                                                <td id="cell-<?= $fullDate ?>" data-date="<?= $fullDate ?>" style="<?= $style ?>"
                                                  class="<?= $class ?>">
                                                    <!-- it will show the event day and event-number -->
                                                    <div class="day-number"><?= $day ?></div>

                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Event overlay container for multi-day events -->
                                <div class="event-overlay-container" id="overlay-week-<?= $weekNumber ?>"
                                  style="position: absolute; top: 30px; left: 0; width: 100%; pointer-events: none;">

                                    <?php

                                    // Step 1 : flatten all unique event
                                    $allEventsFlat = [];
                                    foreach ($eventsByDate as $events) {
                                        foreach ($events as $eventId => $event) {
                                            $allEventsFlat[$eventId] = $event; // overrides duplicates
                                            }
                                        }


                                    // $seenEventIds = []; // Prevent duplicate render
                            
                                    $lanes = []; // NEW: lanes array to track occupied time slots
                                    foreach ($allEventsFlat as $eventId => $event) {
                                        // foreach ($events as $eventId => $event) {
                            
                                        echo "<!-- DEBUG: Event ID: $eventId, Title: {$event['event_title']}, Start: {$event['startdate']}, End: {$event['enddate']} -->";
                                        // if (in_array($eventId, $seenEventIds)) continue;
                                        // $seenEventIds[] = $eventId;
                            
                                        $startDate = $event['startdate'];
                                        $endDate = $event['enddate'] ?? $startDate;

                                        $startTimestamp = strtotime(date('Y-m-d', strtotime($startDate)));
                                        $endTimestamp = strtotime(date('Y-m-d', strtotime($endDate)));
                                        $weekStart = strtotime(date('Y-m-d', strtotime($weekDays[0])));
                                        $weekEnd = strtotime(date('Y-m-d', strtotime($weekDays[6])));

                                        if ($endTimestamp < $weekStart || $startTimestamp > $weekEnd) {
                                            continue;
                                            }

                                        $eventStripStart = max($startTimestamp, $weekStart);
                                        $eventStripEnd = min($endTimestamp, $weekEnd);

                                        $daysFromWeekStart = ($eventStripStart - $weekStart) / 86400;
                                        $eventDurationDays = (($eventStripEnd - $eventStripStart) / 86400) + 1;

                                        $cellWidth = 185.5;
                                        $stripWidth = $eventDurationDays * $cellWidth;
                                        $leftPos = $daysFromWeekStart * $cellWidth;

                                        //  logic to calculate top offset so that events should not overlap 
                                        $laneIndex = 0;
                                        while (true) {
                                            if (!isset($lanes[$laneIndex])) {
                                                $lanes[$laneIndex] = [];
                                                break;
                                                }

                                            $conflict = false;
                                            foreach ($lanes[$laneIndex] as [$existingStart, $existingEnd]) {
                                                if (!($eventStripEnd < $existingStart || $eventStripStart > $existingEnd)) {
                                                    $conflict = true;
                                                    break;
                                                    }
                                                }

                                            if (!$conflict)
                                                break;
                                            $laneIndex++;
                                            }

                                        $lanes[$laneIndex][] = [$eventStripStart, $eventStripEnd];
                                        $topOffset = $laneIndex * 28; // vertical space between events
                            
                                        $fullDuration = (strtotime($endDate) - strtotime($startDate)) / 86400 + 1;
                                        // Debug info
                                        echo "<!-- event: {$event['event_title']} | start={$startDate}, end={$endDate}, left={$leftPos}, width={$stripWidth}, days={$fullDuration}, top={$topOffset} -->";

                                        // we are calcuting full duration of event not the strip width 
                                        echo "<div class='event-strip' id='event-{$eventId}'
                                               draggable='true'
                                                    data-duration='{$fullDuration}'
                                                 style='position: absolute; top: {$topOffset}px; left: {$leftPos}px; width: {$stripWidth}px;' title='" . htmlspecialchars($event['event_title']) . "'>";
                                        echo "<span class='event-text'  id='title-{$eventId}'>" . htmlspecialchars($event['event_title']) . "</span>";
                                        echo "<span class='event-actions'>";
                                        echo "<button class='edit-btn' onclick='event.stopPropagation(); promptEditEvent({$eventId})'><i class='fa fa-pencil'></i></button>";
                                        echo "<button class='dlt-btn' onclick='event.stopPropagation(); deleteEvent({$eventId})'><i class='fa fa-remove'></i></button>";
                                        echo "</span></div>";
                                        }

                                    ?>


                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>
        <section>

            <?php
            wp_enqueue_script('mycustom-script', get_template_directory_uri() . '/assets/js/mycustom-script.js', array(), "", true);
            wp_localize_script("mycustom-script", "cal_vars", ["ajax_url" => admin_url("admin-ajax.php"), "c_month" => $month, "c_year" => $year]);

            return ob_get_clean();
    }
add_shortcode('my-calendar', "render_my_custom_calendar");



function render_calendar_with_ajax()
    {
    $c_month = $_POST['c_month'];
    $c_year = $_POST['c_year'];
    $action = $_POST['method'];
    if ($action == "prev") {
        // Determine navigation months
        $month = $c_month == 1 ? 12 : $c_month - 1;
        $year = $c_month == 1 ? $c_year - 1 : $c_year;

        }
    if ($action == "next") {
        $month = $c_month == 12 ? 1 : $c_month + 1;
        $year = $c_month == 12 ? $c_year + 1 : $c_year;

        }
    if ($action == "filter") {
        $month = $c_month;
        $year = $c_year;

        }


    // PHP section: Prepare dates and variables
// it calculate days in month 
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

    //it converts english output to number
    $firstDayOfMonth = strtotime("$year-$month-01");

    //its tell on that 2025-2-1 was which day of the week 
    $firstDayOfWeek = date('w', $firstDayOfMonth);
    // Create an array of days of the week

    $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

    // function to get just weeks structure in an array 
    function getWeeks($year, $month)
        {
        $weeks = [];
        $currentWeek = [];

        // it calculate days in month 
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        //it converts english output to number
        $firstDayOfMonth = strtotime("$year-$month-01");

        //its tell on that 2025-2-1 was which day of the week 
        $firstDayOfWeek = date('w', $firstDayOfMonth);

        // Add previous month dates to fill first week
        if ($firstDayOfWeek > 0) {
            for ($i = $firstDayOfWeek; $i > 0; $i--) {
                $prevDate = date('Y-m-d', strtotime("$year-$month-01 -$i days"));
                $currentWeek[] = $prevDate;
                }
            }

        // Fill current month
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $currentWeek[] = $date;

            if (count($currentWeek) == 7) {
                $weeks[] = $currentWeek;
                $currentWeek = [];
                }
            }

        // Fill last week with next month days if needed
        if (!empty($currentWeek)) {
            $lastDate = end($currentWeek);
            $daysToAdd = 7 - count($currentWeek);
            for ($i = 1; $i <= $daysToAdd; $i++) {
                $nextDate = date('Y-m-d', strtotime("$lastDate +$i days"));
                $currentWeek[] = $nextDate;
                }
            $weeks[] = $currentWeek;
            }

        return $weeks;
        }


    // Determine navigation months
    $prevMonth = $month == 1 ? 12 : $month - 1;
    $prevYear = $month == 1 ? $year - 1 : $year;
    $nextMonth = $month == 12 ? 1 : $month + 1;
    $nextYear = $month == 12 ? $year + 1 : $year;

    $daysInPrevMonth = cal_days_in_month(CAL_GREGORIAN, $prevMonth, $prevYear);

    // Logic Get all events for the selected month
    $monthStart = "$year-$month-01";
    $monthEnd = date("Y-m-t", strtotime($monthStart));


    $user_id = "";
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        }
    global $wpdb;
    $results = $wpdb->get_results("SELECT * from wp_events WHERE startdate BETWEEN '$monthStart' AND '$monthEnd' AND user_id = $user_id", ARRAY_A);

    // print_r($results);


    $eventsByDate = [];
    if ($results) {
        foreach ($results as $row) {
            // print_r($row);

            $start = new DateTime($row['startdate']);
            $end = isset($row['enddate']) && $row['enddate'] ? new DateTime($row['enddate']) : clone $start;

            // Loop over all dates the event spans
            for ($date = clone $start; $date <= $end; $date->modify('+1 day')) {
                $dateStr = $date->format('Y-m-d');
                if (!isset($eventsByDate[$dateStr])) {
                    $eventsByDate[$dateStr] = [];
                    }
                $eventsByDate[$dateStr][$row['id']] = $row;
                }

            }
        }
    ob_start();
    ?>
            <table class="table table-bordered w-100 table-fixed head-table">
                <thead>
                    <tr>
                        <!-- first show the days of week with loop -->
                        <?php foreach ($daysOfWeek as $day): ?>
                            <th style="background-color: antiquewhite;"><?= htmlspecialchars($day) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
            </table>

            <!-- calender body seperate table-->
            <!-- Weeks container -->
            <div class="calendar-container">

                <!-- here we are actualy using the function -->
                <?php
                $weeks = getWeeks($year, $month);
                foreach ($weeks as $weekNumber => $weekDays): ?>

                    <div class="calendar-row" id="week-<?= $weekNumber ?>" style="position: relative;">
                        <!-- Week days table -->
                        <table class="calendar-table table table-bordered table-fixed w-100 body-table">
                            <tbody>
                                <tr>
                                    <?php foreach ($weekDays as $fullDate):

                                        $day = date('j', strtotime($fullDate));
                                        $isToday = ($fullDate === date('Y-m-d'));
                                        $dayOfWeek = date('w', strtotime($fullDate));
                                        $style = "";
                                        $isCurrentMonth = (int) date('n', strtotime($fullDate)) == $month;
                                        if (!$isCurrentMonth) {
                                            $style .= "color: #ccc;";
                                            } elseif ($dayOfWeek == 0 || $dayOfWeek == 6) {
                                            $style = $isToday ? "background-color: #ffeb3b; color: #000;" : "background-color: #f2f2f2; color: #ff0000;";
                                            }
                                        $class = $isToday ? "today" : "";
                                        ?>

                                        <td id="cell-<?= $fullDate ?>" data-date="<?= $fullDate ?>" style="<?= $style ?>"
                                          class="<?= $class ?>">
                                            <!-- it will show the event day and event-number -->
                                            <div class="day-number"><?= $day ?></div>

                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Event overlay container for multi-day events -->
                        <div class="event-overlay-container" id="overlay-week-<?= $weekNumber ?>"
                          style="position: absolute; top: 30px; left: 0; width: 100%; pointer-events: none;">

                            <?php

                            // Step 1 : flatten all unique event
                            $allEventsFlat = [];
                            foreach ($eventsByDate as $events) {
                                foreach ($events as $eventId => $event) {
                                    $allEventsFlat[$eventId] = $event; // overrides duplicates
                                    }
                                }


                            // $seenEventIds = []; // Prevent duplicate render
                    
                            $lanes = []; // NEW: lanes array to track occupied time slots
                            foreach ($allEventsFlat as $eventId => $event) {
                                // foreach ($events as $eventId => $event) {
                    
                                echo "<!-- DEBUG: Event ID: $eventId, Title: {$event['event_title']}, Start: {$event['startdate']}, End: {$event['enddate']} -->";
                                // if (in_array($eventId, $seenEventIds)) continue;
                                // $seenEventIds[] = $eventId;
                    
                                $startDate = $event['startdate'];
                                $endDate = $event['enddate'] ?? $startDate;

                                $startTimestamp = strtotime(date('Y-m-d', strtotime($startDate)));
                                $endTimestamp = strtotime(date('Y-m-d', strtotime($endDate)));
                                $weekStart = strtotime(date('Y-m-d', strtotime($weekDays[0])));
                                $weekEnd = strtotime(date('Y-m-d', strtotime($weekDays[6])));

                                if ($endTimestamp < $weekStart || $startTimestamp > $weekEnd) {
                                    continue;
                                    }

                                $eventStripStart = max($startTimestamp, $weekStart);
                                $eventStripEnd = min($endTimestamp, $weekEnd);

                                $daysFromWeekStart = ($eventStripStart - $weekStart) / 86400;
                                $eventDurationDays = (($eventStripEnd - $eventStripStart) / 86400) + 1;

                                $cellWidth = 185.5;
                                $stripWidth = $eventDurationDays * $cellWidth;
                                $leftPos = $daysFromWeekStart * $cellWidth;

                                //  logic to calculate top offset so that events should not overlap 
                                $laneIndex = 0;
                                while (true) {
                                    if (!isset($lanes[$laneIndex])) {
                                        $lanes[$laneIndex] = [];
                                        break;
                                        }

                                    $conflict = false;
                                    foreach ($lanes[$laneIndex] as [$existingStart, $existingEnd]) {
                                        if (!($eventStripEnd < $existingStart || $eventStripStart > $existingEnd)) {
                                            $conflict = true;
                                            break;
                                            }
                                        }

                                    if (!$conflict)
                                        break;
                                    $laneIndex++;
                                    }

                                $lanes[$laneIndex][] = [$eventStripStart, $eventStripEnd];
                                $topOffset = $laneIndex * 28; // vertical space between events
                    
                                $fullDuration = (strtotime($endDate) - strtotime($startDate)) / 86400 + 1;
                                // Debug info
                                echo "<!-- event: {$event['event_title']} | start={$startDate}, end={$endDate}, left={$leftPos}, width={$stripWidth}, days={$fullDuration}, top={$topOffset} -->";

                                // we are calcuting full duration of event not the strip width 
                                echo "<div class='event-strip' id='event-{$eventId}'
                                   draggable='true'
                                        data-duration='{$fullDuration}'
                                     style='position: absolute; top: {$topOffset}px; left: {$leftPos}px; width: {$stripWidth}px;' title='" . htmlspecialchars($event['event_title']) . "'>";
                                echo "<span class='event-text'  id='title-{$eventId}'>" . htmlspecialchars($event['event_title']) . "</span>";
                                echo "<span class='event-actions'>";
                                echo "<button class='edit-btn' onclick='event.stopPropagation(); promptEditEvent({$eventId})'><i class='fa fa-pencil'></i></button>";
                                echo "<button class='dlt-btn' onclick='event.stopPropagation(); deleteEvent({$eventId})'><i class='fa fa-remove'></i></button>";
                                echo "</span></div>";
                                }

                            ?>


                        </div>
                    </div>
                <?php endforeach;


                wp_send_json(["success" => true, "html" => ob_get_clean(), "month" => $month, "year" => $year, "message" => "done", "name" => date('F Y', $firstDayOfMonth)]);


    }

add_action("wp_ajax_calender__render", "render_calendar_with_ajax");
add_action("wp_ajax_nopriv_calender__render", "render_calendar_with_ajax");

function render_edit_event()
    {

    // if user is logged in we will now get the event id 
    $eventId = $_POST['event_id'] ?? '';
    $eventId = (int) $eventId;    //to make sure the event id is int
    $newTitle = ($_POST['new_title'] ?? '');

    if (!$eventId || !$newTitle) {

        wp_send_json(['success' => false, 'message' => 'Missing data']);
        //echo "Missing data ID or new Title.";
        exit;
        }

    // to protect the id 

    global $wpdb;
    $updateQuery = $wpdb->query("UPDATE wp_events SET event_title = '$newTitle', editdate = NOW() 
                 WHERE id = $eventId");


    if ($updateQuery !== false) {
        wp_send_json(['success' => true, 'message' => 'Event updated']);
        } else {
        wp_send_json(['success' => false, 'message' => 'Database error: ']);
        }

    }
add_action("wp_ajax_edit_event", "render_edit_event");
add_action("wp_ajax_nopriv_edit_event", "render_edit_event");

function render_add_event()
    {
    $user_id = "";
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        }
    $title = ($_POST['event_title'] ?? '');
    $start = ($_POST['start_date'] ?? '');
    $end = ($_POST['end_date'] ?? '');

    if (!$title || !$start || !$end) {
        wp_send_json(['success' => false, 'message' => 'Missing data']);
        exit;
        }

    global $wpdb;
    $sql = $wpdb->query("INSERT INTO wp_events (event_title, startdate, enddate, adddate ,user_id  )
        VALUES ('$title', '$start', '$end',NOW(), $user_id)");

    if ($wpdb->insert_id > 0) {
        wp_send_json([
            'success' => true,
            'event_title' => $title,
            'start_date' => $start,
            'end_date' => $end,
            "event_id" => $wpdb->insert_id,
            'user_id' => $user_id,
        ]);
        } else {
        wp_send_json(['success' => false, 'message' => 'cannot add']);
        }
    }

add_action("wp_ajax_add_event", "render_add_event");
add_action("wp_ajax_nopriv_add_event", "render_add_event");

function cal_delete_events()
    {

    // if user is logged in we will now get the event id 
    $eventId = $_POST['event_id'] ?? '';
    $eventId = (int) $eventId;    //to make sure the event id is int

    // now check if event id exist or not
    if (!$eventId) {
        wp_send_json(['success' => false, 'message' => 'Missing data']);
        //echo "invalid data or missing ID";
        exit;
        }

    global $wpdb;

    //delete event only if it belongs to logged in user
    $deleteEventQuery = $wpdb->query("DELETE FROM wp_events WHERE id=$eventId");

    if ($deleteEventQuery !== false) {
        wp_send_json(['success' => true, 'message' => 'Event deleted']);
        } else {

        wp_send_json(['success' => false, 'message' => 'Database error']);
        }
    }
add_action("wp_ajax_delete_event", "cal_delete_events");
add_action("wp_Ajax_nopriv_delete_event", "cal_delete_events");

function cal_move_events()
    {

    $eventId = (int) ($_POST['event_id'] ?? 0);
    $newStart = $_POST['new_start'] ?? '';
    $newEnd = $_POST['new_end'] ?? '';

    if (!$eventId || !$newStart || !$newEnd) {
        wp_send_json(['success' => false, 'message' => 'MIssing input']);
        exit;
        }

    global $wpdb;

    $move_query = $wpdb->query("UPDATE wp_events SET startdate='$newStart' ,enddate='$newEnd' ,editdate= NOW()
    WHERE id=$eventId ");

    if ($move_query !== false) {
        wp_send_json(['success' => true, 'message' => 'added on new date success']);

        } else {
        wp_send_json(['success' => false, 'message' => 'Unable to add']);
        }
    }

add_action("wp_ajax_move_event", "cal_move_events");
add_action("wp_ajax_nopriv_move_event", 'cal_move_events');

function my_cal_registration_form()
    {
    ob_start();
    ?>
                <div class="custom-form-mydata">
                    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                        <input type="hidden" name="action" value="register_user">
                        <h3 class="text-center">User Registration Form</h3>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" class="form-control" name="username">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" class="form-control" name="email">
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" class="form-control" name="password">
                        </div>
                        <div class="fetch-link">
                            <input type="submit" value="Register">
                        </div>
                    </form>
                </div>
                <?php
                return ob_get_clean();
    }
add_shortcode('my-cal-user-registration', 'my_cal_registration_form');
function not_show_register_page_to_logged_in_users()
    {
    if (is_user_logged_in() && is_page('registration-form')) {
        // Check if current page uses the calendar shortcode
        global $post;
        if (has_shortcode($post->post_content, 'my-cal-user-registration')) {
            wp_redirect('http://localhost/navneet-xamp-projects/wordpress/calendar-2/');
            exit;
            }
        }
    }
add_action('template_redirect', 'not_show_register_page_to_logged_in_users');

function register_user_function()
    {
    // Validate form fields
    if (empty($_POST['username']) || empty($_POST['email']) || empty($_POST['password'])) {
        // Error: missing fields
        wp_redirect(add_query_arg('register_error', 'missing_fields', wp_get_referer()));
        exit;
        }

    // Check if the email address is already in use
    if (email_exists($_POST['email'])) {
        // Error: email already in use
        wp_redirect(add_query_arg('register_error', 'email_exists', wp_get_referer()));
        exit;
        }

    // Create the user
    $user_id = wp_insert_user(array(
        'user_login' => $_POST['username'],
        'user_email' => $_POST['email'],
        'user_pass' => $_POST['password'],
        'description' => 'desc test',
    ));

    if (is_wp_error($user_id)) {
        // Error: unable to create user
        wp_redirect(add_query_arg('register_error', 'create_user_failed', wp_get_referer()));
        exit;
        }

    // Redirect to success page
    wp_redirect(add_query_arg('register_success', 'true', home_url('/login-page/')));
    exit;
    }

add_action('admin_post_register_user', 'register_user_function');
add_action('admin_post_nopriv_register_user', 'register_user_function');



function my_cal_login_form()
    {
    ob_start();
    ?>
                <div class="custom-form-mydata">
                    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                        <input type="hidden" name="action" value="login_user">
                        <h3 class="text-center">User Login Form</h3>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="usernamelogin" class="form-control" name="usernamelogin">
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="passwordlogin" name="passwordlogin">
                        </div>
                        <div class="fetch-link">
                            <input type="submit" value="Login">
                        </div>
                    </form>
                </div>
                <?php
                return ob_get_clean();
    }
add_shortcode('my-cal-user-login', 'my_cal_login_form');

function show_calendar_page_to_logged_in_users()
    {
    if (is_user_logged_in() && is_page('login-page')) {
        // Check if current page uses the calendar shortcode

        global $post;
        if (has_shortcode($post->post_content, 'my-cal-user-login')) {
            wp_redirect('http://localhost/navneet-xamp-projects/wordpress/calendar-2/');
            exit;
            }
        }
    }
add_action('template_redirect', 'show_calendar_page_to_logged_in_users');

function login_user_function()
    {
    // Validate form fields
    if (empty($_POST['usernamelogin']) || empty($_POST['passwordlogin'])) {
        // Error: missing fields
        wp_redirect(add_query_arg('login_error', 'missing_fields', wp_get_referer()));
        exit;
        }

    // Prepare the user credentials
    $credentials = array(
        'user_login' => $_POST['usernamelogin'],
        'user_password' => $_POST['passwordlogin'],
        'remember' => true, // Optional: remember the user for future sessions
    );

    $user = wp_signon($credentials);

    // Check if sign-in was successful
    if (!is_wp_error($user)) {
        echo 'User logged in successfully!';
        wp_redirect(home_url('/calendar-2/'));
        exit;
        } else {
        echo 'Authentication failed: ' . $user->get_error_message();
        }
    }

add_action('admin_post_login_user', 'login_user_function');
add_action('admin_post_nopriv_login_user', 'login_user_function');

// function creation for learning class concept
function test()
    {
    include 'templates\calendar-class.php';

    $Calendar_class = new Calendar_class();
    //$Calendar_class->show_all_posts();
    include 'templates\calendar-template.php';
    }

// add_action('init', 'test');

function add_to_cart_test()
    {
    echo 'hello';
    }

add_action('woocommerce_single_product_summary
', 'add_to_cart_test');


function enqueue_custom_color_swatch_script()
    {
    if (is_product()) {
        wp_enqueue_script(
            'custom-color-swatch',
            get_template_directory_uri() . '/assets/js/color-swatch.js',
            array(), // or [] if you don’t use jQuery
            null,
            true // load in footer
        );
        }
    }
add_action('wp_enqueue_scripts', 'enqueue_custom_color_swatch_script');

function custom_color_swatches_display()
    {
    global $product;

    if ($product->is_type('variable')) {
        $attributes = $product->get_attributes();

        if (isset($attributes['pa_color'])) {
            $terms = wc_get_product_terms($product->get_id(), 'pa_color', ['fields' => 'all']);
            // print_r($terms);

            echo '<div class="custom-color-swatches"><strong>Choose a color:</strong><br>';
            foreach ($terms as $term) {
                $slug = $term->slug;
                $name = $term->name;

                echo '<span class="color-swatch" data-color="' . esc_attr($slug) . '" title="' . esc_attr($name) . '" style="background-color:' . esc_attr($slug) . ';"></span>';
                }
            echo '</div>';
            }
        }
    }
add_action('woocommerce_before_add_to_cart_button', 'custom_color_swatches_display', 20);

//Showing the title showing it above the price on woocommerce single page using priority
add_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 4);

// show category field below the price
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
add_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 11);

//add custom tabs in single product page
function desc_custom_tab($tabs)
    {
    unset($tabs['description']);
    // Add 'Description ' tab
    $tabs['description_tab'] = array(
        'title' => __('Description tab', 'woocommerce'),
        'priority' => 5,
        'callback' => 'custom_dec_tab'
    );
    $tabs['custom_tab'] = array(
        'title' => __('Custom_tab', 'woocommerce'),
        'priority' => 2,
        'callback' => 'custom_learn_tab'
    );
    return $tabs;
    }
function custom_dec_tab()
    {
    global $product;
    // echo '<pre>' .
    //     print_r($product) .
    //     '</pre>';
    echo '<h2>' . __('Product Description', 'woocommerce') . '</h2>';
    echo apply_filters('the_content', $product->description);
    echo apply_filters('the_content', $product->get_short_description());
    }
function custom_learn_tab()
    {
    echo '<h2>' . __('Custom Tab', 'woocommerce') . '</h2>';
    echo '<p>' . "this is a custom tab" . '</p>';
    }
add_filter('woocommerce_product_tabs', 'desc_custom_tab');

// js for adding by default additional info tab opening
add_action('wp_footer', function () {
    if (is_product()): ?>
                    <script>
                        jQuery(document).ready(function ($) {
                            // Wait for WooCommerce tab JS to initialize
                            setTimeout(function () {
                                // Remove active state from all tabs
                                $('.woocommerce-tabs .wc-tabs li').removeClass('active');
                                $('.woocommerce-Tabs-panel').hide();

                                // Add active to Additional Info tab
                                $('.woocommerce-tabs .wc-tabs li.additional_information_tab').addClass('active');
                                $('#tab-additional_information').show();
                            }, 100);
                        });
                    </script>
                <?php endif;
    });


add_filter('woocommerce_coupon_is_valid', 'custom_coupon_validation', 10, 2);
function custom_coupon_validation($valid, $coupon)
    {
    // Set the coupon code and product ID
    $target_coupon = 'XU7XCG3X';
    $target_product_id = 364; // Change to your product ID

    if (strtolower($coupon->get_code()) === strtolower($target_coupon)) {
        $valid = false; // Default false
        foreach (WC()->cart->get_cart() as $cart_item) {
            if ($cart_item['product_id'] == $target_product_id) {
                $valid = true; // Coupon becomes valid
                break;
                }
            }
        }
    return $valid;
    }

// remove the default color selection option 
add_action('wp_head', function () {
    echo '<style>table.variations{display:none!important;}</style>';
    });

// Code which hides OTHER OPTIONS when free shipping is there 
add_filter('woocommerce_package_rates', 'hide_flat_rate_when_free_shipping', 10, 2);
function hide_flat_rate_when_free_shipping($rates, $package)
    {
    $free_shipping_available = false;

    // Check if free shipping is in the list of available methods
    foreach ($rates as $rate_id => $rate) {
        if ('free_shipping' === $rate->method_id) {
            $free_shipping_available = true;
            break;
            }
        }

    // If free shipping is available, remove flat rate
    if ($free_shipping_available) {
        foreach ($rates as $rate_id => $rate) {
            if ('flat_rate' === $rate->method_id) {
                unset($rates[$rate_id]);
                }
            }
        }

    return $rates;
    }

// Adding custom field in shipping
// 1. Add Custom Field to Shipping Address
add_filter('woocommerce_checkout_fields', 'add_custom_shipping_field');
function add_custom_shipping_field($fields)
    {
    $fields['shipping']['shipping_landmark'] = array(
        'type' => 'text',
        'label' => __('Landmark', 'woocommerce'),
        'placeholder' => __('Enter nearby landmark', 'woocommerce'),
        'required' => true,
        'class' => array('form-row-wide'),
        'priority' => 120,
    );


    // Second Field: Shipping Instructions
    $fields['shipping']['shipping_instructions'] = array(
        'type' => 'textarea',
        'label' => __('Shipping Instructions', 'woocommerce'),
        'placeholder' => __('Any delivery instructions?', 'woocommerce'),
        'required' => false,
        'class' => array('form-row-wide'),
        'priority' => 125,
    );
    return $fields;
    }

// 2. Save Custom Field Value
add_action('woocommerce_checkout_update_order_meta', 'save_custom_shipping_field');
function save_custom_shipping_field($order_id)
    {
    if (!empty($_POST['shipping_landmark'])) {
        update_post_meta($order_id, 'shipping_landmark', sanitize_text_field($_POST['shipping_landmark']));
        }

    if (!empty($_POST['shipping_instructions'])) {
        update_post_meta($order_id, 'shipping_instructions', sanitize_textarea_field($_POST['shipping_instructions']));
        }

    }

// 3. Display Custom Field in Admin Order Page
add_action('woocommerce_admin_order_data_after_shipping_address', 'display_custom_shipping_field_admin', 10, 1);
function display_custom_shipping_field_admin($order)
    {
    $landmark = get_post_meta($order->get_id(), 'shipping_landmark', true);
    $instructions = get_post_meta($order->get_id(), 'shipping_instructions', true);

    if ($landmark) {
        echo '<p><strong>' . __('Landmark', 'woocommerce') . ':</strong> ' . esc_html($landmark) . '</p>';
        }

    if ($instructions) {
        echo '<p><strong>' . __('Shipping Instructions', 'woocommerce') . ':</strong> ' . esc_html($instructions) . '</p>';
        }
    }

// 4. Display on Customer Email
add_filter('woocommerce_email_order_meta_fields', 'email_custom_shipping_field', 10, 3);
function email_custom_shipping_field($fields, $sent_to_admin, $order)
    {
    $landmark = get_post_meta($order->get_id(), 'shipping_landmark', true);
    if ($landmark) {
        $fields['shipping_landmark'] = array(
            'label' => __('Landmark', 'woocommerce'),
            'value' => $landmark,
        );
        }
    return $fields;
    }

/* Add option to billing address also*/
add_filter('woocommerce_checkout_fields', 'add_custom_billing_field');
function add_custom_billing_field($fields)
    {
    $fields['billing']['billing_landmark'] = array(
        'type' => 'text',
        'label' => __('Landmark', 'woocommerce'),
        'placeholder' => __('Enter nearby landmark', 'woocommerce'),
        'required' => true,
        'class' => array('form-row-wide'),
        'priority' => 120,
    );
    $fields['billing']['shipping_instructions'] = array(
        'type' => 'textarea',
        'label' => __('Shipping Instructions', 'woocommerce'),
        'placeholder' => __('Any delivery instructions?', 'woocommerce'),
        'required' => false,
        'class' => array('form-row-wide'),
        'priority' => 125,
    );

    return $fields;

    }

add_action('woocommerce_checkout_update_order_meta', 'save_billing_landmark_field');

function save_billing_landmark_field($order_id)
    {
    if (!empty($_POST['billing_landmark'])) {
        update_post_meta($order_id, '_billing_landmark', sanitize_text_field($_POST['billing_landmark']));
        }
    if (!empty($_POST['shipping_instructions'])) {
        update_post_meta($order_id, '_shipping_instructions', sanitize_textarea_field($_POST['shipping_instructions']));
        }

    }

add_action('woocommerce_admin_order_data_after_billing_address', 'display_billing_landmark_admin', 10, 1);

function display_billing_landmark_admin($order)
    {
    $landmark = get_post_meta($order->get_id(), '_billing_landmark', true);
    if ($landmark) {
        echo '<p><strong>' . __('Landmark') . ':</strong> ' . esc_html($landmark) . '</p>';
        }
    }

/*Add landmark to billing address*/
add_action('woocommerce_order_details_after_shipping_address', 'add_landmark_below_shipping_address', 10, 1);
function add_landmark_below_shipping_address($order)
    {
    $landmark = get_post_meta($order->get_id(), '_shipping_landmark', true);
    if (!empty($landmark)) {
        echo '<p><strong>Landmark:</strong> ' . esc_html($landmark) . '</p>';
        }
    }
/*script for cart page to work with mini cart*/
add_action('wp_enqueue_scripts', function () {
    if (function_exists('is_cart') && is_cart()) {
        wp_enqueue_script('wc-cart-fragments'); // Ensure WooCommerce cart fragments script loads
        }
    });

/* Add cart to the menu */
// cheking using mini cart
add_filter('wp_nav_menu_items', 'add_cart_to_menu', 10, 2);
function add_cart_to_menu($items, $args)
    {
    if ($args->theme_location === 'menu-2') {
        $cart_url = wc_get_cart_url();
        $cart_count = WC()->cart->get_cart_contents_count();

        ob_start();
        woocommerce_mini_cart();
        $mini_cart = ob_get_clean();

        $items .= '<li class="menu-item cart-menu">
            <a class="cart-contents" href="' . esc_url($cart_url) . '">
                <i class="fas fa-shopping-cart"></i>
                <span class="count">(' . esc_html($cart_count) . ')</span>
            </a>
            <div class="mini-cart-wrapper">
                <div class="mini-cart-dropdown">' . $mini_cart . '</div>
            </div>
        </li>';
        }
    return $items;
    }

add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    // Cart icon & count
    ob_start(); ?>
                <a class="cart-contents" href="<?php echo esc_url(wc_get_cart_url()); ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="count">(<?php echo WC()->cart->get_cart_contents_count(); ?>)</span>
                </a>
                <?php
                $fragments['.cart-contents'] = ob_get_clean();

                // Mini cart content only
                ob_start();
                woocommerce_mini_cart();
                $fragments['.mini-cart-dropdown'] = '<div class="mini-cart-dropdown">' . ob_get_clean() . '</div>';
                return $fragments;
    });

/*Show a custom message on qunatity of adding more than 5 to cart */
add_action('woocommerce_before_add_to_cart_button', 'custom_bulk_discount_notice');
function custom_bulk_discount_notice()
    {
    echo '<p style="color: green; font-weight: bold;">Buy more than 5 and get 10% off per unit!</p>';
    }

/*Discount apply on product if product quantity is more than 5*/
add_action('woocommerce_before_calculate_totals', 'custom_discount_based_on_quantity', 20, 1);
function custom_discount_based_on_quantity($cart)
    {
    if (is_admin() && !defined('DOING_AJAX') && !is_cart() && !is_checkout())
        return;

    $discount_percentage = 10; // 10% discount
    $min_quantity = 5;

    foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
        $product = $cart_item['data'];
        $quantity = $cart_item['quantity'];

        // Always use base price (prevent stacking)
        $base_price = $product->get_sale_price() ?: $product->get_regular_price();

        if ($quantity > $min_quantity) {
            $discounted_price = $base_price * (1 - ($discount_percentage / 100));
            $product->set_price($discounted_price);
            } else {
            $product->set_price($base_price); // Reset if condition not met
            }

        // set the custom discount price so can be later use in fragment refresh
        $cart->cart_contents[$cart_item_key]['custom_dynamic_price'] = $product->get_price();
        }
    }
// set the same price everywhere so mini cart can get that price 
add_filter('woocommerce_cart_item_price', 'custom_display_discounted_price', 20, 3);
function custom_display_discounted_price($price_html, $cart_item, $cart_item_key)
    {
    if (isset($cart_item['custom_dynamic_price'])) {
        $price = wc_price($cart_item['custom_dynamic_price']);

        // Check if quantity > 5 and show discount message
        if ($cart_item['quantity'] > 5) {
            $price .= '<br><small style="color: green;">10% discount applied!</small>';
            }

        return $price;
        }

    return $price_html;
    }

/*Add script in for the mini cart refresh*/

add_action('wp_footer', function () { ?>
                <script>
                    document.addEventListener('click', function (e) {
                        const cartLink = e.target.closest('.cart-contents');
                        const miniCart = document.querySelector('.mini-cart-dropdown');

                        if (cartLink && miniCart) {
                            e.preventDefault(); // Prevent redirect to cart
                            miniCart.style.display = (miniCart.style.display === 'block') ? 'none' : 'block';
                        } else if (miniCart && !miniCart.contains(e.target)) {
                            miniCart.style.display = 'none';
                        }
                    });

                    jQuery(document.body).on('wc_fragments_refreshed added_to_cart removed_from_cart updated_cart_totals', function () {
                        const miniCart = document.querySelector('.mini-cart-dropdown');
                        if (miniCart) {
                            miniCart.style.display = 'none';
                        }
                    });

                    // Optional: refresh fragments after cart update
                    jQuery(document.body).on('updated_cart_totals', function () {
                        jQuery.ajax({
                            url: wc_cart_fragments_params.wc_ajax_url.toString().replace('%%endpoint%%', 'get_refreshed_fragments'),
                            type: 'POST',
                            success: function (data) {
                                if (data && data.fragments) {
                                    jQuery.each(data.fragments, function (key, value) {
                                        jQuery(key).replaceWith(value);
                                    });
                                    jQuery(document.body).trigger('wc_fragments_refreshed');
                                }
                            }
                        });
                    });
                </script>
            <?php });

?>
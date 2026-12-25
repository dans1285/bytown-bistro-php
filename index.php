<?php
require_once "helpers.php";
require_once "class_lib.php";

$events = [
    new EventItem("St. Patrick's Day Dinner", "Tuesday, March 17",
        "An Irish four-course meal with shepherd's pie and one green beer.", "$35.00"),
    new EventItem("Spring Fling", "Saturday, April 18",
        "Four of the chef's signature appetizers and a cocktail to welcome spring.", "$40.00"),
];

$pageTitle = "Home";
include "header.php";
include "menu.php";
?>
<div id="content" class="clearfix">
<aside>
    <h2><?= date("l") ?>'s Specials</h2>
    <hr>
    <img src="images/burger_small.jpg" alt="Burger" title="Burger Special" />
    <h3>The Bytown Burger</h3>
    <p>Freshly made all-beef patty served with home fries - $14</p>
    <hr>
    <img src="images/kebobs.jpg" alt="Kebobs" title="Bistro Kebobs" />
    <h3>Bistro Kebobs</h3>
    <p>Tender cuts of beef and chicken, served with your choice of side - $17</p>
    <hr>
    <h2>Private Dining</h2>
    <img src="images/dining_room_sm.jpg" width="228" alt="Dining Room" title="The Bytown Bistro Dining Room" />
    <p>Call us to find out more about our private dining options.</p>
</aside>
<div class="main">
    <h1>Welcome to Bytown Bistro!</h1>
    <p>A neighbourhood bistro in downtown Ottawa serving seasonal comfort food, local beer, and weekly specials.
       Join our newsletter on the Contact page to hear about upcoming events first.</p>
    <h3>Upcoming Events ...</h3>
<?php foreach ($events as $event): ?>
    <p>
        <strong class="event"><?= e($event->getEventName()) ?></strong><br/>
        <strong>Date:</strong> <?= e($event->getEventDate()) ?><br/>
        <strong>Price:</strong> <?= e($event->getEventPrice()) ?><br/>
        <?= e($event->getEventDesc()) ?>
    </p>
<?php endforeach; ?>
</div>
</div>
<?php include "footer.php"; ?>

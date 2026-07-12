<?php 

$uri = $_SERVER["REQUEST_URI"];
$uri_arr = explode("/", $uri);
$url = $uri_arr[count($uri_arr) - 1];

?>

<?php if ($this->Session->read('User')): ?>
    <div class="headingline">
        <h3 class="heading-24 mb-0">My Profile</h3>
    </div>
    <ul class="profile-side-navbar">
        <li>
            <div class="form-group">
                <a href="myAccount" class="nav-link">
                    <i class="fa fa-angle-right"></i>
                    My Account
                </a>
            </div>
        </li>
        <li>
            <div class="form-group">
                <a href="aboutme" class="nav-link">
                    <i class="fa fa-angle-right"></i>
                    About Me
                </a>
            </div>
        </li>
        <li>
            <div class="form-group">
                <a href="mysubjects" class="nav-link">
                    <i class="fa fa-angle-right"></i>
                    My Subjects
                </a>
            </div>
        </li>
        <li>
            <div class="form-group">
                <a href="myservices" class="nav-link">
                    <i class="fa fa-angle-right"></i>
                    My Services
                </a>
            </div>
        </li>
        <li>
            <div class="form-group">
                <a href="buy-subscription" class="nav-link">
                    <i class="fa fa-angle-right"></i>
                    Buy Subscriptions
                </a>
            </div>
        </li>
        <li>
            <div class="form-group">
                <a href="dashboard#currentsub" class="nav-link">
                    <i class="fa fa-angle-right"></i>
                    Dashboard
                </a>
            </div>
        </li>
        <li>
            <div class="form-group">
                <a href="changepassword" class="nav-link">
                    <i class="fa fa-angle-right"></i>
                    Change Password
                </a>
            </div>
        </li>
        <li>
            <div class="form-group">
                <a href="logout" class="nav-link">
                    <i class="fa fa-angle-right"></i>
                    Logout
                </a>
            </div>
        </li>
    </ul>
<?php else: ?>
    <p>
        <div>Teach Online, Become A Homework Guru</div>
        <div>Become a Teacher.</div>
        <div>Share your knowledge!</div>
    </p>
    <p>
        With Homework Guru, it has never been easier to teach online to students across the globe. Why waste time going for a job when you can be your own boss from the comfort of your home? At Homework Guru, you become a part of a community of over 100,000 top academic experts registered globally. Become a part of the ever-growing family today!
    </p>
    <p>
        Everyone has a skill to teach and knowledge to share, so join Homework Guru, become a teacher and share your passion!
    </p>
    <p>
        We are waiting for you.
    </p>
<?php endif; ?>

<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->

<!-- jQuery Script to handle active class -->
<script>
$(document).ready(function() {
    // When a nav-link is clicked
    $(".nav-link").on("click", function() {
        // Remove active class from all links
        $(".nav-link").removeClass("active");

        // Add active class to the clicked link
        $(this).addClass("active");
        
        //  if ($(window).width() <= 767) {
        //     var clickedItem = $(this).closest('li'); // Get the <li> element of the clicked link
        //     var parentUl = clickedItem.closest('ul'); // Get the parent <ul> of the <li>

        //     // Move the clicked <li> to the first position
        //     parentUl.prepend(clickedItem); 
        // }
    });

    // Optionally, highlight the active link based on the current URL on page load
    var currentUrl = window.location.pathname.split('/').pop();
    $(".nav-link").each(function() {
        if ($(this).attr("href") === currentUrl) {
            $(this).addClass("active");
        }
    });
});
</script>

<!-- Add some basic CSS for the active class -->
<style>
    .profile-side-navbar a {
        padding: 0;
        color: #666;
    }
    .profile-side-navbar .form-group i {
        color: #666;
    }
    .profile-side-navbar a.active,
    .profile-side-navbar .form-group a.active i{
        color: #007bff;  
        font-weight: bold; 
    }
    @media screen and (max-width: 767.98px) {
        .profile-side-navbar li a {
            background: transparent;
        }
        .profile-side-navbar li a.active {
            background: #007bff14;
        }
    }
</style>

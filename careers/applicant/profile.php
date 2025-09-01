<?php  
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start(); // Ensure session is started

// Define web_root if not already defined
defined('web_root') ? null : define('web_root', 'https://indabaxug.com/'); // Adjust as needed

// Ensure APPLICANTID is set before proceeding
if (!isset($_SESSION['APPLICANTID'])) {
    die("Error: APPLICANTID session variable is not set.");
}

// Include necessary files safely
$required_files = ["include/applicants.php", "config.php"];
foreach ($required_files as $file) {
    if (!file_exists($file)) {
        die("Error: Missing required file - " . $file);
    }
    require_once $file;
}

// Fetch applicant details
$appl = new Applicants();
$applicant = $appl->single_applicant($_SESSION['APPLICANTID']);
?>

<style type="text/css">
    .panel-body img {
        width: 100%;
        height: 50%;
    }
    .panel-body img:hover {
        cursor: pointer;
    }
</style>

<section id="inner-headline">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="pageTitle">Profile</h2>
            </div>
        </div>
    </div>
</section>

<div class="container" style="margin-top: 10px; min-height: 600px;">
    <div class="row">
        <!-- Sidebar Section -->
        <div class="col-sm-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div id="image-container">
                        <img title="profile image" data-target="#myModal" data-toggle="modal" 
                             src="<?php echo web_root . 'applicant/' . $applicant->APPLICANTPHOTO; ?>">
                    </div>
                </div>
                <ul class="list-group">
                    <li class="list-group-item text-muted">Profile</li>
                    <li class="list-group-item text-right">
                        <span class="pull-left"><strong>Real Name</strong></span> 
                        <?php echo htmlspecialchars($applicant->FNAME . ' ' . substr($applicant->MNAME, 1, 2) . '. ' . $applicant->LNAME); ?>
                    </li>
                </ul>
                <div class="box box-solid">
                    <div class="box-body no-padding">
                        <ul class="nav nav-pills nav-stacked">
                            <li class="<?php echo ($view == 'appliedjobs' || $view == '') ? 'active' : ''; ?>">
                                <a href="<?php echo web_root . 'applicant/index.php?view=appliedjobs'; ?>">
                                    <i class="fa fa-list"></i> Applied Jobs
                                </a>
                            </li>
                            <li class="<?php echo ($view == 'accounts') ? 'active' : ''; ?>">
                                <a href="<?php echo web_root . 'applicant/index.php?view=accounts'; ?>">
                                    <i class="fa fa-user"></i> Accounts
                                </a>
                            </li>
                            <li class="<?php echo ($view == 'message') ? 'active' : ''; ?>">
                                <a href="<?php echo web_root . 'applicant/index.php?view=message'; ?>">
                                    <i class="fa fa-envelope-o"></i> Messages
                                    <span class="label label-success pull-right"><?php echo isset($showMsg->COUNT) ? $showMsg->COUNT : 0; ?></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Section -->
        <div class="col-sm-9">
            <?php
            check_message();
            check_active();
            
            switch ($view) {
                case 'message':
                    require_once("message.php");
                    break;
                case 'notification':
                    require_once("notification.php");
                    break;
                case 'appliedjobs':
                    require_once("appliedjobs.php");
                    break;
                case 'accounts':
                    require_once("accounts.php");
                    break;
                default:
                    require_once("appliedjobs.php");
                    break;
            }
            ?>
        </div>
    </div>
</div>

<?php  
// Clear session variables after loading page
unset($_SESSION['appliedjobs']);
unset($_SESSION['accounts']); 
?>

<!-- Profile Image Upload Modal -->
<div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button class="close" data-dismiss="modal" type="button">×</button>
                <h4 class="modal-title">Choose Image.</h4>
            </div>
            <form action="controller.php?action=photos" enctype="multipart/form-data" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <div class="rows">
                            <div class="col-md-12">
                                <div class="rows">
                                    <div class="col-md-8">
                                        <input name="MAX_FILE_SIZE" type="hidden" value="1000000"> 
                                        <input id="photo" name="photo" type="file">
                                    </div>
                                    <div class="col-md-4"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-default" data-dismiss="modal" type="button">Close</button>
                    <button class="btn btn-primary" name="savephoto" type="submit">Upload Photo</button>
                </div>
            </form>
        </div>
    </div>
</div>

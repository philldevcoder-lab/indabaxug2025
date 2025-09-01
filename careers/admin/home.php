    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Careers Portal Dashboard
        <small>Analytics Overview</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <?php
                // Total Applicants - Using setQuery and loadSingleResult
                $sql_applicants = "SELECT COUNT(*) AS total_applicants FROM `tblapplicants`";
                $mydb->setQuery($sql_applicants);
                $showApplicants = $mydb->loadSingleResult();
                $totalApplicants = isset($showApplicants->total_applicants) ? $showApplicants->total_applicants : 0;
                echo "<h3>".$totalApplicants."</h3>";
              ?>
              <p>Total Applicants</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-stalker"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <?php
                // Active Job Postings - Using setQuery and loadSingleResult
                $sql_jobs = "SELECT COUNT(*) AS total_jobs FROM `tbljob`";
                $mydb->setQuery($sql_jobs);
                $showJobs = $mydb->loadSingleResult();
                $totalJobs = isset($showJobs->total_jobs) ? $showJobs->total_jobs : 0;
                echo "<h3>".$totalJobs."</h3>";
              ?>
              <p>Active Job Postings</p>
            </div>
            <div class="icon">
              <i class="ion ion-briefcase"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <?php
                // New Applications This Month - Using setQuery and loadSingleResult
                $sql_new_applications = "SELECT COUNT(*) AS new_applications FROM `tbljobregistration` WHERE MONTH(`REGISTRATIONDATE`) = MONTH(CURRENT_DATE()) AND YEAR(`REGISTRATIONDATE`) = YEAR(CURRENT_DATE())";
                $mydb->setQuery($sql_new_applications);
                $showNewApps = $mydb->loadSingleResult();
                $newApplications = isset($showNewApps->new_applications) ? $showNewApps->new_applications : 0;
                echo "<h3>".$newApplications."</h3>";
              ?>
              <p>New Applications (This Month)</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <?php
                // Pending Applications - Using setQuery and loadSingleResult
                $sql_pending_applications = "SELECT COUNT(*) AS pending_applications FROM `tbljobregistration` WHERE `REMARKS` = 'Pending'";
                $mydb->setQuery($sql_pending_applications);
                $showPendingApps = $mydb->loadSingleResult();
                $pendingApplications = isset($showPendingApps->pending_applications) ? $showPendingApps->pending_applications : 0;
                echo "<h3>".$pendingApplications."</h3>";
              ?>
              <p>Pending Applications</p>
            </div>
            <div class="icon">
              <i class="ion ion-clock"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- /.row -->

      <!-- Main row -->
      <div class="row">
        <!-- Left col -->
        <section class="col-lg-7 connectedSortable">
          <!-- Custom tabs (Charts with tabs)-->
          <div class="nav-tabs-custom">
            <!-- Tabs within a box -->
            <ul class="nav nav-tabs pull-right">
              <li class="active"><a href="#category-applications-area-chart" data-toggle="tab">Area</a></li>
              <li><a href="#category-applications-donut-chart" data-toggle="tab">Donut</a></li>
              <li class="pull-left header"><i class="fa fa-pie-chart"></i> Applications by Job Category</li>
            </ul>
            <div class="tab-content no-padding">
              <!-- Morris chart - Applications by Category -->
              <div class="chart tab-pane active" id="category-applications-area-chart" style="position: relative; height: 300px;">
                <!-- Chart will be rendered here -->
                <?php
                  // Area Chart - Applications by Category - Using exact table and column names, CATEGORY from tblcategory, JOBID from tbljob, JOBID from tbljobregistration
                  echo '<canvas id="areaChartCanvas" style="height:300px"></canvas>';
                  echo '<script>';
                  echo '  document.addEventListener("DOMContentLoaded", function() {'; // Wait for DOM to load
                  echo '    var areaChartCanvas = document.getElementById("areaChartCanvas").getContext("2d");';
                  echo '    var areaChart = new Chart(areaChartCanvas, {';
                  echo '      type: "line",'; // or "bar" for bar chart
                  echo '      data: {';
                  echo '        labels: [';
                            // Labels from categories - Using exact table and column names, CATEGORY from tblcategory
                            $sql_categories = "SELECT `CATEGORY` FROM `tblcategory`";
                            $mydb->setQuery($sql_categories);
                            $categories_result = $mydb->loadResultList(); // Use loadResultList for multiple rows
                            if ($categories_result) {
                                foreach ($categories_result as $category) {
                                    echo '"'.$category->CATEGORY.'",'; // Access as object property
                                }
                            }
                  echo '        ],';
                  echo '        datasets: [{';
                  echo '          label: "Applications",';
                  echo '          data: [';
                            // Data points (application counts per category) - Using exact table and column names, CATEGORY from tblcategory, JOBID from tbljob, JOBID from tbljobregistration
                            $sql_category_counts = "SELECT c.`CATEGORY`, COUNT(jr.`JOBID`) AS application_count FROM `tblcategory` c LEFT JOIN `tbljob` j ON c.`CATEGORY` = j.`CATEGORY` LEFT JOIN `tbljobregistration` jr ON j.`JOBID` = jr.`JOBID` GROUP BY c.`CATEGORY`";
                            $mydb->setQuery($sql_category_counts);
                            $category_counts_result = $mydb->loadResultList(); // Use loadResultList for multiple rows
                             if ($category_counts_result) {
                                foreach ($category_counts_result as $count_data) {
                                    echo $count_data->application_count.','; // Access as object property
                                }
                            }
                  echo '          ],';
                  echo '          borderColor: "rgba(0, 166, 90, 1)",'; // Green color
                  echo '          backgroundColor: "rgba(0, 166, 90, 0.7)",'; // Semi-transparent green fill
                  echo '          fill: true';
                  echo '        }]';
                  echo '      },';
                  echo '      options: { responsive: true, maintainAspectRatio: false }'; // Adjust options as needed
                  echo '    });';
                  echo '  });';
                  echo '</script>';
                ?>
              </div>
              <div class="chart tab-pane" id="category-applications-donut-chart" style="position: relative; height: 300px;">
                 <?php
                  // Donut Chart - Applications by Category - Using exact table and column names, CATEGORY from tblcategory, JOBID from tbljob, JOBID from tbljobregistration
                  echo '<canvas id="donutChartCanvas" style="height:300px"></canvas>';
                  echo '<script>';
                  echo '  document.addEventListener("DOMContentLoaded", function() {'; // Wait for DOM to load
                  echo '    var donutChartCanvas = document.getElementById("donutChartCanvas").getContext("2d");';
                  echo '    var donutChart = new Chart(donutChartCanvas, {';
                  echo '      type: "doughnut",';
                  echo '      data: {';
                  echo '        labels: [';
                            // Labels for donut - Using exact table and column names, CATEGORY from tblcategory
                             $mydb->setQuery($sql_categories); // Re-use the category SQL query
                             $categories_result_donut = $mydb->loadResultList();
                             if ($categories_result_donut) {
                                foreach ($categories_result_donut as $category_donut) {
                                    echo '"'.$category_donut->CATEGORY.'",';
                                }
                            }
                  echo '        ],';
                  echo '        datasets: [{';
                  echo '          data: [';
                             // Data points for donut (application counts per category) - Using exact table and column names, CATEGORY from tblcategory, JOBID from tbljob, JOBID from tbljobregistration
                             $mydb->setQuery($sql_category_counts); // Re-use the category counts SQL query
                             $category_counts_donut_result = $mydb->loadResultList();
                             if ($category_counts_donut_result) {
                                foreach ($category_counts_donut_result as $count_data_donut) {
                                    echo $count_data_donut->application_count.',';
                                }
                            }
                  echo '          ],';
                  echo '          backgroundColor: [ // Example colors, customize as needed
                                    "rgba(255, 99, 132, 0.8)",
                                    "rgba(54, 162, 235, 0.8)",
                                    "rgba(255, 206, 86, 0.8)",
                                    "rgba(75, 192, 192, 0.8)",
                                    "rgba(153, 102, 255, 0.8)",
                                    "rgba(255, 159, 64, 0.8)",
                                  ],';
                  echo '        }]';
                  echo '      },';
                  echo '      options: { responsive: true, maintainAspectRatio: false }'; // Adjust options as needed
                  echo '    });';
                  echo '  });';
                  echo '</script>';
                ?>
              </div>
            </div>
          </div>
          <!-- /.nav-tabs-custom -->

          <!-- Recent Applicants -->
          <div class="box box-success">
            <div class="box-header">
              <i class="fa fa-users"></i>
              <h3 class="box-title">Recent Applicants</h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <ul class="products-list product-list-in-box">
                <?php
                  // Recent Applicants - Using setQuery and loadSingleResult
                  $sql_recent_applicants = "SELECT `FNAME`, `LNAME`, `EMAILADDRESS`, `APPLICANTPHOTO` FROM `tblapplicants` ORDER BY `APPLICANTID` DESC LIMIT 5"; // Get the 5 most recent applicants
                  $mydb->setQuery($sql_recent_applicants);
                  $recentApplicants = $mydb->loadResultList(); // Use loadResultList for multiple rows

                  if ($recentApplicants) { // Check if there are recent applicants
                      foreach ($recentApplicants as $applicant_item) {
                          $applicant_name = $applicant_item->FNAME . " " . $applicant_item->LNAME; // Access as object property
                          $applicant_email = $applicant_item->EMAILADDRESS; // Access as object property
                          $applicant_photo = !empty($applicant_item->APPLICANTPHOTO) ? web_root . $applicant_item->APPLICANTPHOTO : 'dist/img/avatar5.png'; // Access as object property
                          echo '<li class="item">';
                          echo '  <div class="product-img">';
                          echo '    <img src="'.$applicant_photo.'" alt="Applicant Image">';
                          echo '  </div>';
                          echo '  <div class="product-info">';
                          echo '    <a href="javascript:void(0)" class="product-title">'.$applicant_name.'</a>';
                          echo '    <span class="product-description">'.$applicant_email.'</span>';
                          echo '  </div>';
                          echo '</li>';
                      }
                  } else {
                      echo "No recent applicants."; // Display message if no applicants
                  }
                ?>
              </ul>
            </div>
            <!-- /.box-body -->
            <div class="box-footer text-center">
              <a href="javascript:void(0)" class="uppercase">View All Applicants</a>
            </div>
            <!-- /.box-footer -->
          </div>
          <!-- /.box -->
        </section>
        <!-- /.Left col -->

        <!-- right col (We are only adding the ID to make the widgets sortable)-->
        <section class="col-lg-5 connectedSortable">

          <!-- Job Openings by Company (using tblcompany) -->
          <div class="box box-solid bg-light-blue-gradient">
            <div class="box-header">
              <div class="pull-right box-tools">
                <button type="button" class="btn btn-primary btn-sm pull-right" data-widget="collapse" data-toggle="tooltip" title="Collapse" style="margin-right: 5px;">
                  <i class="fa fa-minus"></i></button>
                <button type="button" class="btn btn-primary btn-sm pull-right" data-widget="remove" data-toggle="tooltip" title="Remove" >
                  <i class="fa fa-times"></i></button>
              </div>
              <i class="fa fa-building-o"></i>
              <h3 class="box-title">
                Job Openings by Organization
              </h3>
            </div>
            <div class="box-body">
              <div id="job-openings-chart" style="height: 250px; width: 100%;">
                <?php
                  // Bar Chart - Job Openings by Company - Using setQuery and loadSingleResult
                  echo '<canvas id="barChartCanvas" style="height:250px"></canvas>';
                  echo '<script>';
                  echo '  document.addEventListener("DOMContentLoaded", function() {'; // Wait for DOM to load
                  echo '    var barChartCanvas = document.getElementById("barChartCanvas").getContext("2d");';
                  echo '    var barChart = new Chart(barChartCanvas, {';
                  echo '      type: "bar",';
                  echo '      data: {';
                  echo '        labels: [';
                            // Company Names Labels - Using setQuery and loadSingleResult
                            $sql_companies = "SELECT `COMPANYNAME` FROM `tblcompany`";
                            $mydb->setQuery($sql_companies);
                            $companies_result = $mydb->loadResultList();
                            if ($companies_result) {
                                foreach ($companies_result as $company) {
                                    echo '"'.$company->COMPANYNAME.'",'; // Access as object property
                                }
                            }
                  echo '        ],';
                  echo '        datasets: [{';
                  echo '          label: "Openings",';
                  echo '          data: [';
                            // Job Opening Counts per Company Data - Using setQuery and loadSingleResult
                            $sql_company_jobs = "SELECT c.`COMPANYNAME`, COUNT(j.`JOBID`) AS job_count FROM `tblcompany` c LEFT JOIN `tbljob` j ON c.`COMPANYID` = j.`COMPANYID` GROUP BY c.`COMPANYNAME`";
                            $mydb->setQuery($sql_company_jobs);
                            $company_jobs_result = $mydb->loadResultList();
                            if ($company_jobs_result) {
                                foreach ($company_jobs_result as $job_count_data) {
                                    echo $job_count_data->job_count.','; // Access as object property
                                }
                            }
                  echo '          ],';
                  echo '          backgroundColor: "rgba(60, 141, 188, 0.9)",'; // Blue color
                  echo '          borderColor: "rgba(60, 141, 188, 1)",';
                  echo '          borderWidth: 1';
                  echo '        }]';
                  echo '      },';
                  echo '      options: { responsive: true, maintainAspectRatio: false, scales: { yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }] } }'; // Adjust options as needed
                  echo '    });';
                  echo '  });';
                  echo '</script>';
                ?>
              </div>
            </div>
            <!-- /.box-body-->
             <div class="box-footer no-border">
              <p class="text-center" style="color:white;">
                Job openings across different organizations.
              </p>
            </div>
          </div>
          <!-- /.box -->


          <!-- Application Status Overview -->
          <div class="box box-solid bg-teal-gradient">
            <div class="box-header">
              <i class="fa fa-th"></i>
              <h3 class="box-title">Application Status</h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn bg-teal btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn bg-teal btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                </button>
              </div>
            </div>
            <div class="box-body border-radius-none">
              <div class="chart" id="application-status-line-chart" style="height: 250px;">
                <?php
                  // Line Chart - Application Status - Using setQuery and loadSingleResult
                  echo '<canvas id="statusLineChartCanvas" style="height:250px"></canvas>';
                  echo '<script>';
                  echo '  document.addEventListener("DOMContentLoaded", function() {'; // Wait for DOM to load
                  echo '    var statusLineChartCanvas = document.getElementById("statusLineChartCanvas").getContext("2d");';
                  echo '    var statusLineChart = new Chart(statusLineChartCanvas, {';
                  echo '      type: "line",';
                  echo '      data: {';
                  echo '        labels: ["Pending", "Reviewed", "Shortlisted", "Offered", "Hired"],'; // Example statuses - Customize based on your workflow
                  echo '        datasets: [{';
                  echo '          label: "Applications",';
                  echo '          data: [';
                            // Counts for each Application Status - Using setQuery and loadSingleResult
                            $statuses = ["Pending", "Reviewed", "Shortlisted", "Offered", "Hired"]; // Example statuses
                            foreach ($statuses as $status) {
                              $sql_status_count = "SELECT COUNT(*) AS status_count FROM `tbljobregistration` WHERE `REMARKS` = '$status'"; // Adjust query based on how you track status
                              $mydb->setQuery($sql_status_count);
                              $status_result = $mydb->loadSingleResult();
                              $status_count = isset($status_result->status_count) ? $status_result->status_count : 0;
                              echo $status_count.',';
                            }
                  echo '          ],';
                  echo '          borderColor: "rgba(255, 255, 255, 0.8)",'; // White line
                  echo '          backgroundColor: "rgba(255, 255, 255, 0.0)",'; // No fill
                  echo '          pointRadius: 5,';
                  echo '          pointColor: "#fff",';
                  echo '          pointStrokeColor: "rgba(60,141,188,1)",'; // Blue points
                  echo '          pointHighlightFill: "#fff",';
                  echo '          pointHighlightStroke: "rgba(60,141,188,1)",';
                  echo '        }]';
                  echo '      },';
                  echo '      options: { responsive: true, maintainAspectRatio: false, legend: { labels: { fontColor: "white" } }, scales: { yAxes: [{ ticks: { beginAtZero: true, fontColor: "white" } }], xAxes: [{ ticks: { fontColor: "white" } }] } }'; // Adjust options as needed
                  echo '    });';
                  echo '  });';
                  echo '</script>';
                ?>
              </div>
            </div>
            <!-- /.box-body -->
             <div class="box-footer no-border">
              <p class="text-center" style="color:white;">
                Overview of application progress through different stages.
              </p>
            </div>
            <!-- /.box-footer -->
          </div>
          <!-- /.box -->


          <!-- Calendar Widget (Optional - can be repurposed or removed) -->
          <div class="box box-solid bg-green-gradient">
            <div class="box-header">
              <i class="fa fa-calendar"></i>
              <h3 class="box-title">Upcoming Events & Deadlines</h3>
              <!-- tools box -->
              <div class="pull-right box-tools">
                <!-- button with a dropdown -->
                <div class="btn-group">
                  <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown">
                    <i class="fa fa-bars"></i></button>
                  <ul class="dropdown-menu pull-right" role="menu">
                    <li><a href="#">Add New Event</a></li>
                    <li><a href="#">Clear Events</a></li>
                    <li class="divider"></li>
                    <li><a href="#">View Calendar</a></li>
                  </ul>
                </div>
                <button type="button" class="btn btn-success btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn btn-success btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                </button>
              </div>
              <!-- /. tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
              <!--The calendar -->
              <div id="calendar" style="width: 100%"></div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer text-black">
              <div class="row">
                <div class="col-sm-6">
                  <!-- Progress bars (Example - can be repurposed for application process stages) -->
                  <div class="clearfix">
                    <span class="pull-left">Applications Screening</span>
                    <small class="pull-right">60%</small>
                  </div>
                  <div class="progress xs">
                    <div class="progress-bar progress-bar-green" style="width: 60%;"></div>
                  </div>

                  <div class="clearfix">
                    <span class="pull-left">Interviews Scheduled</span>
                    <small class="pull-right">30%</small>
                  </div>
                  <div class="progress xs">
                    <div class="progress-bar progress-bar-green" style="width: 30%;"></div>
                  </div>
                </div>
                <!-- /.col -->
                <div class="col-sm-6">
                  <div class="clearfix">
                    <span class="pull-left">Offers Released</span>
                    <small class="pull-right">10%</small>
                  </div>
                  <div class="progress xs">
                    <div class="progress-bar progress-bar-green" style="width: 10%;"></div>
                  </div>
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->
            </div>
          </div>
          <!-- /.box -->

        </section>
        <!-- right col -->
      </div>
      <!-- /.row (main row) -->

    </section>
    <!-- /.content -->
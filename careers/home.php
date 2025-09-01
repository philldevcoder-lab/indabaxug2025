<style>
    .slides li {
        position: relative;
        height: 500px;
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .slide-1 {
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('<?php echo web_root; ?>plugins/home-plugins/img/slides/3.jpg');
    }
    .slide-2 {
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('<?php echo web_root; ?>plugins/home-plugins/img/slides/indaba23.jpg');
    }
    .flex-caption {
        text-align: center;
        color: white;
        font-size: 1.5rem;
    }
</style><section id="banner">
  <!-- Slider -->
  <div id="main-slider" class="flexslider">
    <ul class="slides">
    <li class="slide-1">
                <div class="flex-caption">
                    <h3 class="text-light">Empowering Innovation</h3> 
                    <p>Building AI-driven career opportunities for the future.</p> 
                </div>
            </li>
            <li class="slide-2">
                <div class="flex-caption">
                    <h3>Excel in Your Career</h3> 
                    <p>Specialization is the key to professional success.</p> 
                </div>
            </li>
    </ul>
  </div>
</section> 

<section id="call-to-action-2">
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12  text-center d-flex justify-content-center">
        <h3>Partner with AI Industry Leaders</h3>
        <p>We foster long-term strategic partnerships between job seekers and leading AI-driven organizations, ensuring career growth and sustainability in the tech industry.</p>
      </div>
    </div>
  </div>
</section>

<section id="content">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="aligncenter">
          <h2 class="aligncenter">Top AI Employers</h2>
        </div>
        <br/>
      </div>
    </div>
    
    <?php 

      $sql = "SELECT * FROM `tblcompany`";
      $mydb->setQuery($sql);
      $comp = $mydb->loadResultList();

      foreach ($comp as $company ) { 
    ?>
      <div class="col-sm-4 info-blocks">
        <i class="icon-info-blocks fa fa-building-o"></i>
        <div class="info-blocks-in">
          <h3><?php echo $company->COMPANYNAME;?></h3>
          <p>Location: <?php echo $company->COMPANYADDRESS;?></p>
          <p>Contact: <?php echo $company->COMPANYCONTACTNO;?></p>
        </div>
      </div>
    <?php } ?>
  </div>
</section>

<section class="section-padding gray-bg">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="section-title text-center">
          <h2>Featured Job Categories</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <?php 

          $sql = "SELECT * FROM `tblcategory`";
          $mydb->setQuery($sql);
          $cur = $mydb->loadResultList();

          foreach ($cur as $result) {
            echo '<div class="col-md-3" style="font-size:15px;padding:5px">* <a href="'.web_root.'index.php?q=category&search='.$result->CATEGORY.'">'.$result->CATEGORY.'</a></div>';
          }
        ?>
      </div>
    </div>
  </div>
</section>    

<section id="content-3-10" class="content-block data-section nopad content-3-10">
  <div class="image-container col-sm-6 col-xs-12 pull-left">
    <div class="background-image-holder"></div>
  </div>
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6 col-sm-offset-6 col-xs-12 content">
        <h3>Meet Our Team</h3>
        <p>At IndabaX Uganda, we are more than just colleagues; we are a passionate community united by a shared vision for AI in Africa. Our team thrives on collaboration, innovation, and a deep commitment to making a tangible impact.  We believe in fostering a supportive and inclusive environment where every team member is empowered to contribute their unique skills and perspectives.</p>
      </div>
    </div>
  </div>
</section>

<div class="about home-about">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <div class="block-heading-two">
          <h3><span>Our Programs</span></h3>
        </div>
        <p>We offer career development programs, AI training, mentorship sessions, and networking events to bridge the gap between talent and opportunity in the AI industry.</p>
      </div>
      <div class="col-md-4">
        <div class="block-heading-two">
          <h3><span>Latest AI Job News</span></h3>
        </div>
        <div class="panel-group" id="accordion-alt3">
          <div class="panel"> 
            <div class="panel-heading">
              <h4 class="panel-title">
                <a data-toggle="collapse" data-parent="#accordion-alt3" href="#collapseOne-alt3">
                  <i class="fa fa-angle-right"></i> AI Career Trends 2025
                </a>
              </h4>
            </div>
            <div id="collapseOne-alt3" class="panel-collapse collapse">
              <div class="panel-body">
                Discover the latest job trends and skills required in the AI industry for 2025 and beyond.
              </div>
            </div>
          </div>
          <div class="panel">
            <div class="panel-heading">
              <h4 class="panel-title">
                <a data-toggle="collapse" data-parent="#accordion-alt3" href="#collapseTwo-alt3">
                  <i class="fa fa-angle-right"></i> How to Land Your First AI Job
                </a>
              </h4>
            </div>
            <div id="collapseTwo-alt3" class="panel-collapse collapse">
              <div class="panel-body">
                A step-by-step guide on launching a career in AI, from skill-building to networking.
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="block-heading-two">
          
          <h3><span>Testimonials <?php 
          echo "Document root" . $_SERVER['DOCUMENT_ROOT'];
          ?></span></h3>
        </div>
        <div class="testimonials">
          <div class="active item">
            <blockquote>
              <p>"IndabaX Uganda Careers Portal helped me secure my dream job in AI. The platform is truly transformative!"</p>
            </blockquote>
            <div class="carousel-info">
              <img alt="User" src="plugins/home-plugins/img/avatar.png" class="pull-left">
              <div class="pull-left">
                <span class="testimonials-name">Martin K.</span>
                <span class="testimonials-post">ML Researcher</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

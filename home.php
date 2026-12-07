  <section id="banner">
   
  <!-- Slider -->
        <div id="main-slider" class="flexslider">
            <ul class="slides">
              <li>
                <img src="<?php echo web_root; ?>plugins/home-plugins/img/slides/1.jpg" alt="" />
                <div class="flex-caption">
                    <h3>innovation</h3> 
          <p>We create the opportunities</p> 
           
                </div>
              </li>
              <li>
                <img src="<?php echo web_root; ?>plugins/home-plugins/img/slides/2.jpg" alt="" />
                <div class="flex-caption">
                    <h3>Specialize</h3> 
          <p>Success depends on work</p> 
           
                </div>
              </li>
            </ul>
        </div>
  <!-- end slider -->
  </section> 
  <!-- serach bar slider -->
  
  Text
  
  
  <!-- search bar slider -->
  <section id="call-to-action-2">
    <div class="container">
      <div class="row">
        <div class="col-md-10 col-sm-9">
          <h3>CV Advertising</h3>
          <p>Development of successful, long term, strategic relationships between customers and suppliers, based on achieving best practice and sustainable competitive advantage. In the business partner model, HR professionals work closely with business leaders and line managers to achieve shared organisational objectives.</p>
        </div>
       <!--  <div class="col-md-2 col-sm-3">
          <a href="#" class="btn btn-primary">Read More</a>
        </div> -->
      </div>
    </div>
  </section>
  
  <section id="content">
  

<style>
/* Company Section */
.company-section {
    padding: 60px 0;
    background: #f5f8fc;
}

.company-title {
    text-align: center;
    margin-bottom: 40px;
}

.company-title h2 {
    font-size: 30px;
    font-weight: 700;
    color: #222;
    position: relative;
    padding-bottom: 15px;
}

.company-title h2:after {
    content: "";
    width: 65px;
    height: 3px;
    background: #007bff;
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
}

.company-card {
    background: #fff;
    padding: 30px 22px;
    margin-bottom: 25px;
    border-radius: 10px;
    border: 1px solid #e8edf3;
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
    min-height: 220px;
    transition: all 0.3s ease;
}

.company-card:hover {
    transform: translateY(-7px);
    border-color: transparent;
    box-shadow:
        0 10px 30px rgba(0, 123, 255, 0.25),
        0 5px 20px rgba(255, 0, 150, 0.20),
        0 5px 25px rgba(0, 220, 150, 0.20);
}

.company-icon {
    width: 55px;
    height: 55px;
    line-height: 55px;
    text-align: center;
    background: #eaf3ff;
    color: #007bff;
    font-size: 25px;
    border-radius: 10px;
    margin-bottom: 18px;
    transition: all 0.3s ease;
}

.company-card:hover .company-icon {
    background: #007bff;
    color: #fff;
}

.company-card h3 {
    font-size: 19px;
    font-weight: 700;
    color: #222;
    margin-bottom: 15px;
}

.company-card p {
    font-size: 14px;
    line-height: 24px;
    color: #666;
    margin-bottom: 8px;
    word-wrap: break-word;
}

.company-card p i {
    color: #007bff;
    width: 20px;
    margin-right: 5px;
}

@media(max-width:767px) {
    .company-section {
        padding: 35px 0;
    }

    .company-title h2 {
        font-size: 25px;
    }

    .company-card {
        min-height: auto;
    }
}
</style>

<section class="company-section">
    <div class="container">

        <div class="row">
            <div class="col-md-12">
                <div class="company-title">
                    <h2>Our Companies</h2>
                    <p>Explore our registered companies and their contact information.</p>
                </div>
            </div>
        </div>

        <div class="row">

            <?php
                $sql = "SELECT * FROM `tblcompany`";
                $mydb->setQuery($sql);
                $comp = $mydb->loadResultList();

                foreach ($comp as $company) {
            ?>

            <div class="col-md-4 col-sm-6">
                <div class="company-card">

                    <div class="company-icon">
                        <i class="fa fa-building-o"></i>
                    </div>

                    <h3>
                      <?php echo '<a href="'.web_root.'index.php?q=hiring&search='.$company->COMPANYNAME.'">'.$company->COMPANYNAME.'</a>';?>
                    </h3>

                    <p>
                        <i class="fa fa-map-marker"></i>
                        <strong>Address:</strong>
                        <?php echo htmlspecialchars($company->COMPANYADDRESS, ENT_QUOTES, 'UTF-8'); ?>
                    </p>

                    <p>
                        <i class="fa fa-phone"></i>
                        <strong>Contact:</strong>
                        <?php echo htmlspecialchars($company->COMPANYCONTACTNO, ENT_QUOTES, 'UTF-8'); ?>
                    </p>

                </div>
            </div>

            <?php } ?>

        </div>
    </div>
</section>

  </section>
  
  
<style>
/* Popular Jobs Section */
.popular-jobs-section {
    padding: 60px 0;
    background: #f5f8fc;
}

.popular-jobs-section .section-title {
    margin-bottom: 35px;
}

.popular-jobs-section .section-title h2 {
    font-size: 30px;
    font-weight: 700;
    color: #222;
    margin-bottom: 12px;
}

.popular-jobs-section .section-title p {
    color: #777;
    font-size: 15px;
}

.job-category {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 8px;
    padding: 15px 18px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.job-category a {
    display: block;
    color: #444;
    font-size: 15px;
    font-weight: 500;
    text-decoration: none;
}

.job-category a i {
    color: #007bff;
    margin-right: 10px;
}

.job-category:hover {
    background: #007bff;
    border-color: #007bff;
    transform: translateY(-4px);
    box-shadow: 0 5px 15px rgba(0,123,255,0.15);
}

.job-category:hover a,
.job-category:hover a i {
    color: #fff;
}

@media(max-width:767px) {
    .popular-jobs-section {
        padding: 35px 0;
    }
    .popular-jobs-section .section-title h2 {
        font-size: 24px;
    }
}
</style>

<section class="popular-jobs-section">
    <div class="container">

        <div class="row">
            <div class="col-md-12">
                <div class="section-title text-center">
                    <h2>Popular Jobs</h2>
                    <p>Explore popular job categories and find your career opportunity.</p>
                </div>
            </div>
        </div>

        <div class="row">

            <?php
                $sql = "SELECT * FROM `tblcategory`";
                $mydb->setQuery($sql);
                $cur = $mydb->loadResultList();

                foreach ($cur as $result) {
            ?>

                <div class="col-md-3 col-sm-6">
                    <div class="job-category">
                        <a href="<?php echo web_root; ?>index.php?q=category&amp;search=<?php echo urlencode($result->CATEGORY); ?>">
                            <i class="fa fa-briefcase"></i>
                            <?php echo htmlspecialchars($result->CATEGORY, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </div>
                </div>

            <?php } ?>

        </div>
    </div>
</section>
    
  <section id="content-3-10" class="content-block data-section nopad content-3-10">
  <div class="image-container col-sm-6 col-xs-12 pull-left">
    <div class="background-image-holder">

    </div>
  </div>

  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6 col-sm-offset-6 col-xs-12 content">
        <div class="editContent">
          <h3>Our Team</h3>
        </div>
        <div class="editContent"  style="height:235px;">
          <p> 
          Our "one team" attitude breaks down silos and helps us engage equally effectively from the C-suite to the front line. Our collaborative working style emphasizes teamwork, trust, and tolerance for diverging opinions. People tell us we are down-to-earth, approachable and fun.<br/><br/>

          We have a passion for our clients' true results and a pragmatic drive for action that starts Monday morning 8am and doesn't let up. We rally clients with our infectious energy, to make change stick.<br/><br/>

          And we never go it alone. We support and are supported to develop our own personal results stories. We balance challenging and co-creating with our clients, building the internal capabilities required for them to create repeatable results. </p>
        </div> 
      </div>
    </div><!-- /.row-->
  </div><!-- /.container -->
</section>
  
  <div class="about home-about">
        <div class="container">
            
            <div class="row">
              <div class="col-md-4">
                <!-- Heading and para -->
                <div class="block-heading-two">
                  <h3><span>Programes</span></h3>
                </div>
                <p>Sed ut perspiciaatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur. <br><br>Sed ut perspiciaatis iste natus error sit voluptatem probably haven't heard of them accusamus.</p>
              </div>
              <div class="col-md-4">
                <div class="block-heading-two">
                  <h3><span>Latest News</span></h3>
                </div>    
                <!-- Accordion starts -->
                <div class="panel-group" id="accordion-alt3">
                 <!-- Panel. Use "panel-XXX" class for different colors. Replace "XXX" with color. -->
                  <div class="panel"> 
                  <!-- Panel heading -->
                   <div class="panel-heading">
                    <h4 class="panel-title">
                      <a data-toggle="collapse" data-parent="#accordion-alt3" href="#collapseOne-alt3">
                      <i class="fa fa-angle-right"></i> Accordion Heading Text Item # 1
                      </a>
                    </h4>
                   </div>
                   <div id="collapseOne-alt3" class="panel-collapse collapse">
                    <!-- Panel body -->
                    <div class="panel-body">
                      Sed ut perspiciaatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas
                    </div>
                   </div>
                  </div>
                  <div class="panel">
                   <div class="panel-heading">
                    <h4 class="panel-title">
                      <a data-toggle="collapse" data-parent="#accordion-alt3" href="#collapseTwo-alt3">
                      <i class="fa fa-angle-right"></i> Accordion Heading Text Item # 2
                      </a>
                    </h4>
                   </div>
                   <div id="collapseTwo-alt3" class="panel-collapse collapse">
                    <div class="panel-body">
                      Sed ut perspiciaatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas
                    </div>
                   </div>
                  </div>
                  <div class="panel">
                   <div class="panel-heading">
                    <h4 class="panel-title">
                      <a data-toggle="collapse" data-parent="#accordion-alt3" href="#collapseThree-alt3">
                      <i class="fa fa-angle-right"></i> Accordion Heading Text Item # 3
                      </a>
                    </h4>
                   </div>
                   <div id="collapseThree-alt3" class="panel-collapse collapse">
                    <div class="panel-body">
                      Sed ut perspiciaatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas
                    </div>
                   </div>
                  </div>
                  <div class="panel">
                   <div class="panel-heading">
                    <h4 class="panel-title">
                      <a data-toggle="collapse" data-parent="#accordion-alt3" href="#collapseFour-alt3">
                      <i class="fa fa-angle-right"></i> Accordion Heading Text Item # 4
                      </a>
                    </h4>
                   </div>
                   <div id="collapseFour-alt3" class="panel-collapse collapse">
                    <div class="panel-body">
                      Sed ut perspiciaatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas
                    </div>
                   </div>
                  </div>
                </div>
                <!-- Accordion ends -->
                
              </div>
              
              <div class="col-md-4">
                <div class="block-heading-two">
                  <h3><span>Testimonials</span></h3>
                </div>  
                     <div class="testimonials">
                    <div class="active item">
                      <blockquote><p>Lorem ipsum dolor met consectetur adipisicing. Aorem psum dolor met consectetur adipisicing sit amet, consectetur adipisicing elit, of them jean shorts sed magna aliqua. Lorem ipsum dolor met.</p></blockquote>
                      <div class="carousel-info">
                      <img alt="" src="img/team4.jpg" class="pull-left">
                      <div class="pull-left">
                        <span class="testimonials-name">Marc Cooper</span>
                        <span class="testimonials-post">Technical Director</span>
                      </div>
                      </div>
                    </div>
                  </div>
              </div>
              
            </div>
            
                        
             
            <br>
           
            </div>
            
          </div>
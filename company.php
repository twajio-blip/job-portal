 <style>
   
/* Company Section */
.company-section {
    padding: 70px 0;
    background: #f7f9fc;
}

/* Section Heading */
.section-title {
    text-align: center;
    margin-bottom: 45px;
}

.section-title h2 {
    font-size: 32px;
    font-weight: 700;
    color: #172b4d;
    margin-bottom: 12px;
}

.section-title p {
    color: #777;
    font-size: 15px;
}

/* Company Card */
.company-card {
    background: #fff;
    padding: 35px 25px;
    margin-bottom: 30px;
    border-radius: 12px;
    text-align: center;
    position: relative;
    overflow: hidden;
    border: 1px solid #edf0f5;
    transition: all 0.4s ease;
    box-shadow: 0 5px 20px rgba(0,0,0,0.04);
}

/* Gradient Top Border */
.company-card:before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(
        90deg,
        #007bff,
        #00c6ff,
        #7b2ff7,
        #ff4ecd
    );
}

/* Multicolor Hover Shadow */
.company-card:hover {
    transform: translateY(-10px);
    border-color: transparent;
    box-shadow:
        0 12px 30px rgba(0, 123, 255, 0.15),
        0 10px 35px rgba(123, 47, 247, 0.12),
        0 8px 30px rgba(255, 78, 205, 0.10);
}

/* Company Icon */
.company-icon {
    width: 75px;
    height: 75px;
    line-height: 75px;
    margin: 0 auto 22px;
    border-radius: 50%;
    background: linear-gradient(135deg, #007bff, #00c6ff);
    color: #fff;
    font-size: 32px;
    transition: all 0.4s ease;
}

.company-card:hover .company-icon {
    background: linear-gradient(
        135deg,
        #7b2ff7,
        #ff4ecd,
        #007bff
    );
    transform: rotateY(180deg);
}

/* Company Name */
.company-info h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.5;
}

.company-info h3 a {
    color: #172b4d;
    text-decoration: none;
    transition: 0.3s;
}

.company-card:hover h3 a {
    background: linear-gradient(
        90deg,
        #007bff,
        #7b2ff7,
        #ff4ecd
    );
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Company Details */
.company-details {
    text-align: left;
    margin-bottom: 20px;
}

.company-details p {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: #687386;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 12px;
}

.company-details i {
    color: #007bff;
    font-size: 17px;
    min-width: 18px;
    margin-top: 3px;
}

/* Explore Link */
.company-link {
    display: inline-block;
    color: #007bff;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: 0.3s;
}

.company-link i {
    margin-left: 5px;
    transition: 0.3s;
}

.company-link:hover {
    color: #7b2ff7;
    text-decoration: none;
}

.company-link:hover i {
    margin-left: 10px;
}

/* Responsive */
@media (max-width: 767px) {
    .company-section {
        padding: 45px 15px;
    }

    .section-title h2 {
        font-size: 26px;
    }

    .company-card {
        padding: 30px 20px;
    }
}
 </style>
<section id="content" class="company-section">
    <div class="container">

        <div class="row">

            <?php
                $sql = "SELECT * FROM `tblcompany`";
                $mydb->setQuery($sql);
                $comp = $mydb->loadResultList();

                foreach ($comp as $company) {
            ?>

            <div class="col-sm-4 col-md-4">
                <div class="company-card">

                    <div class="company-icon">
                        <i class="fa fa-building-o"></i>
                    </div>

                    <div class="company-info">

                        <h3>
                            <a href="<?php echo web_root.'index.php?q=hiring&search='.urlencode($company->COMPANYNAME); ?>">
                                <?php echo htmlspecialchars($company->COMPANYNAME); ?>
                            </a>
                        </h3>

                        <div class="company-details">
                            <p>
                                <i class="fa fa-map-marker"></i>
                                <span>
                                    <?php echo htmlspecialchars($company->COMPANYADDRESS); ?>
                                </span>
                            </p>

                            <p>
                                <i class="fa fa-phone"></i>
                                <span>
                                    <?php echo htmlspecialchars($company->COMPANYCONTACTNO); ?>
                                </span>
                            </p>
                        </div>

                        <a class="company-link"
                           href="<?php echo web_root.'index.php?q=hiring&search='.urlencode($company->COMPANYNAME); ?>">
                            Explore Company <i class="fa fa-arrow-right"></i>
                        </a>

                    </div>
                </div>
            </div>

            <?php } ?>

        </div>
    </div>
</section>

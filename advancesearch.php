 
<style type="text/css">
#content {
	min-height: 500px; 
}
#content .panel {
	padding: 10px;
}

 .panel-body label {
 	font-size: 20px; 
 }
 .panel-body input {
 	font-size: 15px;
 }
  .panel-body > .row {
  	margin-bottom:10px;
  }
</style>
<form action="index.php?q=result&searchfor=advancesearch" method="POST"> 
 <section id="content">
	<div class="container content">
		<div class="col-sm-2"></div>
		<!--<div class="col-sm-8">
					<div class="panel">
						<div class="panel-header"></div>
						<div class="panel-body">
							<div class="row">
								<div class="col-sm-12 search1">
									<label class="col-sm-3">SEARCH:</label>
									<div class="col-sm-9">
										<input class="form-control" type="" name="SEARCH" placeholder="Search For">
									</div>
								</div>
							</div>  
							<div class="row">
								<div class="col-sm-12 search1">
									<label class="col-sm-3">COMPANY:</label>
									<div class="col-sm-9">
										<select class="form-control" name="COMPANY">
											<option value="">All</option>
											<?php
												$sql = "SELECT * FROM tblcompany";
												$mydb->setQuery($sql);
												$res = $mydb->loadResultList();
												foreach ($res as $row) { 
													echo '<option>'.$row->COMPANYNAME.'</option>';
												}
											?>
										</select>
									</div>
								</div>
							</div>   
							<div class="row">
								<div class="col-sm-12 search1">
									<label class="col-sm-3">FUNCTION:</label>
									<div class="col-sm-9">
										<select class="form-control" name="CATEGORY">
											<option value="">All</option>
											<?php
												$sql = "SELECT * FROM `tblcategory`";
												$mydb->setQuery($sql);
												$res = $mydb->loadResultList();
												foreach ($res as $row) { 
													echo '<option>'.$row->CATEGORY.'</option>';
												}
											?>
										</select>
									</div>
								</div>
							</div>  
								<div class="row">
								<div class="col-sm-12 search1">
									<label class="col-sm-3"></label>
									<div class="col-sm-9">
										 <input type="submit" name="submit" class="btn btn-success">
									</div>
								</div>
							</div>  
						</div>
					</div> 
		</div>-->
		
<style>
/* Search Panel */
.search-panel {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e5eaf1;
    box-shadow: 0 5px 20px rgba(0,0,0,0.07);
    overflow: hidden;
    margin-bottom: 20px;
}

.search-header {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #fff;
    padding: 16px 22px;
    font-size: 17px;
    font-weight: 600;
}

.search-body {
    padding: 25px;
}

.search1 {
    margin-bottom: 18px;
}

.search1 label {
    font-weight: 600;
    color: #344054;
    padding-top: 10px;
    font-size: 13px;
}

.search1 .form-control {
    height: 43px;
    border: 1px solid #dce3ec;
    border-radius: 7px;
    box-shadow: none;
    transition: all .3s ease;
}

.search1 .form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0,123,255,.10);
}

.search-btn {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #fff;
    border: none;
    padding: 10px 28px;
    border-radius: 7px;
    font-weight: 600;
    transition: .3s;
}

.search-btn:hover {
    background: #004494;
    color: #fff;
    transform: translateY(-2px);
}

@media(max-width:767px) {
    .search1 label {
        padding-bottom: 7px;
    }
}
</style>

<div class="col-sm-8">
    <div class="search-panel">

        <div class="search-header">
            <i class="fa fa-search"></i> Search Employee
        </div>

        <div class="search-body">

            <div class="row search1">
                <label class="col-sm-3">SEARCH:</label>
                <div class="col-sm-9">
                    <input class="form-control"
                           type="text"
                           name="SEARCH"
                           placeholder="Search by keyword, name or designation">
                </div>
            </div>

            <div class="row search1">
                <label class="col-sm-3">COMPANY:</label>
                <div class="col-sm-9">
                    <select class="form-control" name="COMPANY">
                        <option value="">All Companies</option>
                        <?php
                            $sql = "SELECT * FROM tblcompany";
                            $mydb->setQuery($sql);
                            $res = $mydb->loadResultList();

                            foreach ($res as $row) {
                                echo '<option value="'.htmlspecialchars($row->COMPANYNAME, ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($row->COMPANYNAME, ENT_QUOTES, 'UTF-8').'</option>';
                            }
                        ?>
                    </select>
                </div>
            </div>

            <div class="row search1">
                <label class="col-sm-3">FUNCTION:</label>
                <div class="col-sm-9">
                    <select class="form-control" name="CATEGORY">
                        <option value="">All Functions</option>
                        <?php
                            $sql = "SELECT * FROM tblcategory";
                            $mydb->setQuery($sql);
                            $res = $mydb->loadResultList();

                            foreach ($res as $row) {
                                echo '<option value="'.htmlspecialchars($row->CATEGORY, ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($row->CATEGORY, ENT_QUOTES, 'UTF-8').'</option>';
                            }
                        ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3"></div>
                <div class="col-sm-9">
                    <button type="submit" name="submit" class="btn search-btn">
                        <i class="fa fa-search"></i> Search Now
                    </button>
                    <button type="reset" class="btn btn-default">
                        <i class="fa fa-refresh"></i> Reset
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

		<div class="col-sm-2"></div> 
	</div>
 </section>
 </form>
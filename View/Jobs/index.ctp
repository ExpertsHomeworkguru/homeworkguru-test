<?php
$this->Html->css('select2.min', array('block' => 'css'));
$this->Html->script('select2.min', array('block' => 'script'));
?>

<style>
    .header-three .header-nav {
    height: 100px;
    padding-top: 5px;
}
.header-three .header-nav.add-header-three {
    border: 0;
    height: 100px;
    padding-top: 0;
    box-shadow: 0 4px 15px rgb(0 0 0/8%);
    transition-duration: .4s;
}


.select2-container {
    width: 100% !important;
}

.select2-container--default .select2-selection--single {
    height: 38px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    background: #fff;
    transition: all .2s ease;
}

.select2-container--default .select2-selection--single:hover {
    border-color: #0d6efd;
}

.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.15rem rgba(13,110,253,.20);
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
    padding-left: 15px;
    padding-right: 40px;
    color: #495057;
    font-size: 15px;
}

.select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: #6c757d;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 20px;
    right: 8px;
}

.select2-container--default .select2-selection--single .select2-selection__arrow b {
    margin-top: 6px;
}

.select2-container--default.select2-container--open .select2-selection--single {
    border-color: #0d6efd;
}

.select2-dropdown {
    border: 1px solid #ced4da;
    border-radius: 4px;
    overflow: hidden;
}

.select2-search--dropdown {
    padding: 10px;
}

.select2-search--dropdown .select2-search__field {
    height: 38px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    padding: 8px 12px;
}

.select2-results__option {
    padding: 10px 15px;
    font-size: 15px;
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background: #0d6efd;
    color: #fff;
}

.select2-container--default .select2-results__option[aria-selected=true] {
    background: #e9f3ff;
    color: #0d6efd;
}

@media (max-width: 767.98px){
#mobile_btn {
    top: 41px;
}
}
</style>

<!--<h2 style="text-align:center;">CollegeKa- The #1 Job & Internship Hub for College Students <i class="fas fa-graduation-cap"></i></h2>-->



<div class="job-search-box container container mt-5 mt-md-0 mb-3">
<div class="card-body p-4">
<div class="row">

                <div class="col-md-12 text-center mb-4">

                    <h2 class="mb-2">
                        Find Academic Jobs
                    </h2>

                    <p class="text-muted">
                        Search Academic jobs by Job Category and City
                    </p>

                </div>
            
<div class="col-md-5">

<label>Job Category</label>

<select id="job_category" class="form-control job-search-select select2">

<option value="">Search Job Category</option>

<?php if(!empty($jobCategoryList)){ ?>

<?php foreach($jobCategoryList as $category){ ?>

<?php $name=trim($category['jobs']['job_category']); ?>

<option
value="<?php echo strtolower(trim(str_replace(' ','-',$name))); ?>"
<?php echo (!empty($searchCategory) && $searchCategory==$name)?'selected':''; ?>
>

<?php echo h($name); ?>

</option>

<?php } ?>

<?php } ?>

</select>

</div>



<div class="col-md-5">

<label>City</label>

<select id="job_city" class="form-control job-search-select select2">

<option value="">Search City</option>

<?php if(!empty($cityList)){ ?>

<?php foreach($cityList as $cityRow){ ?>

<?php $city=trim($cityRow['cities']['city']); ?>

<option
value="<?php echo strtolower(trim(str_replace(' ','-',$city))); ?>"
<?php echo (!empty($searchCity) && $searchCity==$city)?'selected':''; ?>
>

<?php echo h($city); ?>

</option>

<?php } ?>

<?php } ?>

</select>

</div>



<div class="col-md-2">

<label>&nbsp;</label>

<button id="jobSearch" class="job-search-btn btn btn-primary btn-block">

<i class="fa fa-search"></i> Search

</button>

</div>

</div>
</div>
</div>

<div class="container p-5">
<div class="row">

 <?php $i=1; foreach($page as $row):
 $id=$row['Job']['id'];
 $photo=$row['Job']['logo'];
 ?>
<div class="card col-12">
<div class="card-body">
<div class="mentor-widget">
<div class="user-info-left">
<div class="mentor-img">
<?php if(!empty($row['Job']['logo'])){ ?>
<img src="https://www.homeworkguru.com/jobs/<?php echo $photo; ?>" class="img-fluid" alt="User Image" style="height:200px;width:200px;">
<?php }else{ ?>
<img src="https://www.homeworkguru.com/assets/img/user/jobs.jpg" class="img-fluid" alt="User Image" style="height:200px;width:200px;">

<?php } ?>
</div>
<div class="user-info-cont">

<h5 class="usr-name"><a href="<?php echo $this->Html->url('/academic-jobs/'.$id); ?>"><?php echo ucfirst($row['Job']['job_title']);?></a></h5>
<p class="mentor-type"> <h5><span class="badge bg-danger ">
<?php echo ucfirst($row['Job']['organisation']);?> </span></h5>  
</p>
<div class="rating">

</div>
<div class="mentor-details">
<p class="user-location"><i class="fas fa-map-marker-alt"></i> <?php echo ucfirst($row['Localities']['locality']);?>    <span class="badge rounded-pill bg-primary ">Actively Hiring</span></p>

<p class="mentor-type">Posted On: <?php $date=date('d-m-Y',strtotime($row['Job']['createdAt']));
echo $date;
?></p>
</div>
</div>
</div>
<div class="user-info-right">
<div class="user-infos">
<ul>
<li><i class="fas fa-briefcase"></i> <?php echo ucfirst($row['Job']['job_type']);?></li>
<li><i class="fas fa-graduation-cap"></i> <?php echo ucfirst($row['Department']['name']);?></li>
<li><i class="fas fa-list"></i> <?php echo ucfirst($row['Job']['job_level']);?></li>

<li><i class="fas fa-map-marker-alt"></i> <?php echo ucfirst($row['CityProvince']['province']);?>, <?php echo ucfirst($row['City']['city']);?></li>
<li><i class="far fa-money-bill-alt"></i><?php echo ucfirst($row['Job']['currency']);?><?php echo ' '.$row['Job']['amount'];?><?php if($row['Job']['max_amount']>0){ echo ' - '.$row['Job']['max_amount'];}?></li>
</ul>
</div>
<div class="mentor-booking">
<a class="apt-btn" href="<?php echo $this->Html->url('/academic-jobs/'.$id); ?>">Apply</a>


</div>
</div>
</div>
</div>
</div>
 <?php $i++; endforeach;?>
<div style="text-align:center">
<?php echo $this->Paginator->prev('« Previous'); ?>&nbsp&nbsp&nbsp&nbsp
<?php echo $this->Paginator->numbers(); ?>&nbsp&nbsp&nbsp&nbsp
<?php echo $this->Paginator->next('Next »'); ?> 
</div>
</div>

</div>

<script>

  $("#jobSearch").click(function(){

    var category = $("#job_category").val();
        var city = $("#job_city").val();

    if(!category && !city){

        alert("Please select Job Category or City");

        return;

    }

    var url = "";

    if(category && city){

        url = "/" + category + "-jobs-in-" + city;

    }
    else if(category){

        url = "/" + category + "-jobs";

    }
    else{

        url = "/" + city + "-jobs";

    }

    window.location.href = url;

});

  $(function(){

    $('.select2').select2({

        width:'100%'

    });

});
</script>
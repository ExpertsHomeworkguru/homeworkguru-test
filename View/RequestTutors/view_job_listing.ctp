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


<div class="container mt-5 mt-md-0 mb-3">

    <div class="">

        <div class="card-body p-4">

            <div class="row">

                <div class="col-md-12 text-center mb-4">

                    <h2 class="mb-2">
                        Find Tutor Jobs
                    </h2>

                    <p class="text-muted">
                        Search tutor jobs by Subject / Stream and City
                    </p>

                </div>

            </div>


            <div class="row">

                <!-- Subject -->

                <div class="col-lg-5 col-md-5 mb-3">

                    <label>
                        Subject / Stream
                    </label>

                    <select
                        class="form-control select2"
                        id="jobSubject" data-placeholder="Search by Subject / Stream">

                        <option value="">
                            Select Subject / Stream
                        </option>

                        <?php foreach($subjectList as $subject){

    $subjectName = trim($subject['request_tutors']['subject']);

?>

<option
    value="<?php echo $subjectName; ?>"
    data-slug="<?php echo SeoUtility::slug($subjectName); ?>"
    <?php if($subjectName == $searchSubject){ echo 'selected="selected"'; } ?>>

    <?php echo $subjectName; ?>

</option>

<?php } ?>

                    </select>

                </div>



                <!-- City -->

                <div class="col-lg-5 col-md-5 mb-3">

                    <label>
                        City
                    </label>

                    <select
                        class="form-control select2"
                        id="jobCity" data-placeholder="Search by City">

                       <option value="">Select City</option>

<?php
$selectedCity = $searchCity;

if (!empty($searchState)) {
    $selectedCity .= ', ' . $searchState;
}

foreach ($cityList as $city) {

    $cityName = trim(
        $city['city_provinces']['city'] . ', ' .
        $city['cities']['state']
    );
?>

<option
    value="<?php echo $cityName; ?>"
    data-slug="<?php echo SeoUtility::slug($cityName); ?>"
    <?php echo ($cityName == $selectedCity) ? 'selected="selected"' : ''; ?>>

    <?php echo $cityName; ?>

</option>

<?php } ?>
                    </select>

                </div>



                <!-- Search -->

                <div class="col-lg-2 col-md-2 mb-3">

                    <label>&nbsp;</label>

                    <button
                        type="button"
                        class="btn btn-primary btn-block"
                        id="searchTutorJobs">

                        <i class="fa fa-search"></i>

                        Search

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="container p-3">
<div class="row">

 <?php $i=1; foreach($page as $row):
 $id=$row['RequestTutor']['id'];
 $photo=$row['User']['photo'];
 ?>
<div class="card col-12">
<div class="card-body">
<div class="mentor-widget">
<div class="user-info-left">
<div class="mentor-img">
<?php if(!empty($row['User']['photo'])){ ?>
<img src="https://www.homeworkguru.com/img/userphoto/<?php echo $photo; ?>" class="img-fluid" alt="User Image" style="height:200px;width:200px;">
<?php }else{ ?>
<img src="https://www.homeworkguru.com/assets/img/user/jobs.jpg" class="img-fluid" alt="User Image" style="height:200px;width:200px;">

<?php } ?>
</div>
<div class="user-info-cont">

<h4 class="usr-name"><a href="<?php echo $this->Html->url('/tutor-jobs/'.$id); ?>"><?php echo ucfirst($row['RequestTutor']['job_title']);?></a></h4>
<p class="mentor-type">Posted By: <?php $poster = isset($row['User']['fname']) ? trim($row['User']['fname']) : ''; echo h($poster !== '' ? ucfirst($poster) : 'Student'); ?></p>
<div class="rating">
<!--<i class="fas fa-star filled"></i>
<i class="fas fa-star filled"></i>
<i class="fas fa-star filled"></i>
<i class="fas fa-star filled"></i>
<i class="fas fa-star"></i>
<span class="d-inline-block average-rating">(17)</span>-->
</div>
<div class="mentor-details">
<p class="user-location"><i class="fas fa-map-marker-alt"></i><?php echo ucfirst($row['CityProvince']['province']);?>, <?php echo ucfirst($row['City']['city']);?>, <?php echo ucfirst($row['Country']['country_name']);?></p>
<p class="mentor-type">Posted On: <?php $date=date('d-m-Y',strtotime($row['RequestTutor']['createdAt']));
echo $date;
?></p>
</div>
</div>
</div>
<div class="user-info-right">
<div class="user-infos">
<ul>
<li><i class="fas fa-book-open"></i> <?php echo ucfirst($row['RequestTutor']['subject']);?></li>
<li><i class="fas fa-graduation-cap"></i> <?php echo ucfirst($row['Grade']['name']);?></li>
<li><i class="fas fa-map-marker-alt"></i> <?php echo ucfirst($row['City']['city']);?>, <?php echo ucfirst($row['Country']['country_name']);?></li>
<li><i class="far fa-money-bill-alt"></i><?php echo ucfirst($row['RequestTutor']['currency']);?><?php echo $row['RequestTutor']['amount'];?></li>
</ul>
</div>
<div class="mentor-booking">
<a class="apt-btn" href="<?php echo $this->Html->url('/tutor-jobs/'.$id); ?>">Apply</a>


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

    $("#searchTutorJobs").click(function(){

    var subject = $("#jobSubject option:selected").attr("data-slug");
    var city    = $("#jobCity option:selected").attr("data-slug");

    if(!subject && !city){
        alert("Please select Subject or City");
        return;
    }

    var url = "";

    if(subject && city){

    url = "/tutor-jobs/" + subject + "-tutor-jobs-in-" + city;

}
else if(subject){

    url = "/tutor-jobs/" + subject + "-tutor-jobs";

}
else{

    url = "/tutor-jobs/" + city + "-tutor-jobs";

}

window.location.href = url;

});


$(document).ready(function () {

    $('.select2').select2({
        width: '100%',
        allowClear: true,
        placeholder: function () {
            return $(this).data('placeholder');
        }
    });
$("#jobSubject").trigger("change");
$("#jobCity").trigger("change");
});

</script>
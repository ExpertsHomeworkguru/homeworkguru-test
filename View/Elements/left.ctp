<div  id="aside"class="box" > 

			<div class="padding">

				<!-- Logo (Max. width = 200px) -->
				<p id="logo"><a href="#"><?php echo $this->html->image('logo2.png');?></a></p>


				<!-- Create a new project -->
				<p id="btn-create" class="box">   <a href="/admin/users/index/"><span>Admin Section</span></a></p>

			</div> <!-- /padding -->
			<ul>
			<li>Add Services</li>
            <ul class="box">
				<li><?php echo $this->html->link('Add Service Category','/admin/users/addServices');?></li>
				<li><?php echo $this->html->link('Add Service Subcategory','/admin/users/addSubCategories');?></li>
			</ul>
			
            <li>Page Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('Add Page','/admin/pages/addPage/');?></li>
						<li><?php echo $this->html->link('View Page','/admin/pages/viewPage/');?></li>
						<li><?php echo $this->html->link('Add Subject','/admin/users/addSubject');?></li>
						<li><?php echo $this->html->link('Add Boards','/admin/users/addBoards');?></li>
						<li><?php echo $this->html->link('Add Services','/admin/users/addServices');?></li>
						<li><?php echo $this->html->link('Add Keywords','/admin/users/addKeywords');?></li>
						<li><?php echo $this->html->link('Add Questions','/admin/pages/addQuestion');?></li>
			  </ul>	
			</ul>
				<ul>
            <li>Leads Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('View Leads','/admin/leads/viewLead/');?></li>
			  </ul>	
			</ul>
				<ul>
            <li>Academic Jobs Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('Tutor Requests','/admin/RequestTutors/viewRequest/');?></li>
						<li><?php echo $this->html->link('Jobs','/admin/Jobs/addJobs/');?></li>
						<li><?php echo $this->html->link('View Jobs','/admin/Jobs/viewJobs/');?></li>
							<li><?php echo $this->html->link('View Applied Jobs','/admin/Jobs/viewAppliedJobs/');?></li>
			  </ul>	
			</ul>
		
    		<ul>
            	<li>Product and Service Management</li>
		  		<ul class="box">
					<li>
						<?php echo $this->html->link('View Product','/admin/pages/viewProducts/');?>
					</li>
					<li>
						<?php echo $this->html->link('View Service','/admin/pages/viewServices/');?>
					</li>							
	  			</ul>		
	  		
						<!-- Order -->
			<ul>
            	<li>View Order</li>
			  		<ul class="box">
						<li><?php echo $this->html->link('View Order','/admin/pages/viewOrders/');?></li>							
			  		</ul>	
			</ul>
			<!-- Order -->
            <li>Online Tutoring Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('View Online Tutoring','/admin/pages/viewSchedule/');?></li>
			  </ul>	
			</ul>
			<ul>
            <li>Question Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('View Assignment','/admin/pages/viewAssinment/');?></li>
			  </ul>	
			</ul>
			<ul>
            <li>Tutor Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('View Tutors ('.$tutorCount.')','/admin/pages/viewTutors/');?></li>
						
												<li><?php echo $this->html->link('Search Tutors ('.$tutorCount.')','/admin/pages/viewTutorsNew/');?></li>
													<li><?php echo $this->html->link('Premium Tutors','/admin/pages/viewPremiumTutors/');?></li>
			  </ul>	
			</ul>
			<ul>
			<li>Institute Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('View Institutes ('.$instituteCount.')','/admin/pages/viewTutors/2');?></li>
						
												<li><?php echo $this->html->link('Search Institutes ('.$instituteCount.')','/admin/pages/viewTutorsNew/2');?></li>
													<li><?php echo $this->html->link('Premium Institutes','/admin/pages/viewPremiumTutors/2');?></li>
						<li><?php echo $this->html->link('Inactive Tutors & Institutes','/admin/pages/viewTutors/0');?></li>
						<li><?php echo $this->html->link('Register an Institute','/tutors/myAccount',array('target'=>'_blank'));?></li>
			  </ul>	
			</ul>
			<ul>
            <li>Editing Service Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('View Services ('.$helpCount.')','/admin/pages/viewHelp/');?></li>
			  </ul>	
			</ul>
				<ul>
            <li>Add Data</li>
			   <ul class="box">
						<li><?php echo $this->html->link('Add Institutes','/admin/users/addInstitute/');?></li>
							<li><?php echo $this->html->link('Add State','/admin/users/addCity/');?></li>
								<li><?php echo $this->html->link('Add City/Province','/admin/users/addCityProvince/');?></li>
									<li><?php echo $this->html->link('Add Locality','/admin/users/addLocality/');?></li>
									<li><?php echo $this->html->link('Add Lat - Long','/admin/users/addLatLong/');?></li>
			  </ul>	
			</ul>
		</div>
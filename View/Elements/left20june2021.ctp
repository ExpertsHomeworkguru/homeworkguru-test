<div  id="aside"class="box" > 

			<div class="padding">

				<!-- Logo (Max. width = 200px) -->
				<p id="logo"><a href="#"><?php echo $this->html->image('logo2.png');?></a></p>


				<!-- Create a new project -->
				<p id="btn-create" class="box">   <a href="/admin/users/index/"><span>Admin Section</span></a></p>

			</div> <!-- /padding -->
			<ul>
            <li>Page Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('Add Page','/admin/pages/addPage/');?></li>
						<li><?php echo $this->html->link('View Page','/admin/pages/viewPage/');?></li>
						<li><?php echo $this->html->link('Add Subject','/admin/users/addSubject');?></li>
			  </ul>	
			</ul>
			<ul>
            <li>Assignment Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('View Assignment','/admin/pages/viewAssinment/');?></li>
			  </ul>	
			</ul>
			<ul>
            <li>Tutor Management</li>
			   <ul class="box">
						<li><?php echo $this->html->link('View Tutors ('.$tutorCount.')','/admin/pages/viewTutors/');?></li>
			  </ul>	
			</ul>
		</div>
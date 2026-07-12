function validateUplodForm(){
	 	var topic	=	$('#SubjectTopics').val();
		var title	=	$('#SubjectTitle').val();
		var date	=	$('#date').val();
		var grade	=	$('#SubjectGrade').val();
		var details	=	$('#SubjectDetails').val();
		var file	=	$('#SubjectFile').val();

		var SubjectSpecialization	=	$('#SubjectSpecialization').val();
		var SubjectTypesOfHelp	    =	$('#SubjectTypesOfHelp').val();
		var SubjectCourseType	    =	$('#SubjectCourseType').val();
		var course_id	            =	$('#course_id').val();
		var SubjectPlagiarism	    =	$('#SubjectPlagiarism').val();
		 

		
		

		if(topic	=="" || topic =='Topic'){
			alert("Please add Topics.");
			$('#SubjectTopics').focus();
			return false;
		}
		if(title	=="" || title =='Title'){
			alert("Please add title");
			$('#SubjectTitle').focus();
			return false;
		}
		
		if(grade	=="" || grade=='Grade'){
			alert("Please add grade");
			$('#SubjectGrade').focus();
			return false;
		}
		if(SubjectSpecialization	== "" || SubjectSpecialization =='Select Specialization'){
			alert("Please Selct Specialization.");
			$('#SubjectSpecialization').focus();
			return false;
		}

		if(SubjectTypesOfHelp	== "" || SubjectTypesOfHelp =='Types Of Help'){
			alert("Please Selct Types Of Help you Need.");
			$('#SubjectTypesOfHelp').focus();
			return false;
		}
		if(SubjectCourseType	== "" || SubjectCourseType =='Course Type'){
			alert("Please Selct Course Type.");
			$('#SubjectCourseType').focus();
			return false;
		}
		


		if(course_id == "" || course_id =='Course'){
			alert("Please Selct Course.");
			$('#course_id').focus();
			return false;
		}

		if(SubjectPlagiarism == "" || SubjectPlagiarism =='Plagiarism %'){
			alert("Please Selct Plagiarism %.");
			$('#SubjectPlagiarism').focus();
			return false;
		}
		if(details	=="" || details=='Details'){
			alert("Please add details");
			$('#SubjectDetails').focus();
			return false;
		}
		if(date	=="" || date=='Due Date'){
			alert("Please fill Due Date.");
			$('#SubjectDate').focus();
			return false;
		}
		
		
		return true;
}


function addPage(){
	var pagename	=	$("#PageName").val();
	var	pageurl		=	$("#PageUrl").val();
	if(pagename ==""){
		alert("Page name can not be blank");
		$("#PageName").focus();
		return false;
	}
	if(pageurl ==""){
		alert("Page url can not be blank");
		$("#PageUrl").focus();
		return false;
	}
	
	return true;
};

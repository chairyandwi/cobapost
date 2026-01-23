//[editor Javascript]

//Project:	EduAdmin - Responsive Admin Template
//Primary use:   Used only for the wysihtml5 Editor 


//Add text editor
    $(function () {
    "use strict";

    // Replace the <textarea id="editor1"> with a CKEditor
	// instance, using default configuration.
	if (typeof CKEDITOR !== 'undefined' && $('#editor1').length) {
		CKEDITOR.replace('editor1');
	}
	//bootstrap WYSIHTML5 - text editor
	if ($('.textarea').length && typeof $.fn.wysihtml5 === 'function') {
		$('.textarea').wysihtml5();
	}
	
  });


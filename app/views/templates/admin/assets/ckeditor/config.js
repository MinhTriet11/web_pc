/**
 * @license Copyright (c) 2003-2020, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see https://ckeditor.com/legal/ckeditor-oss-license
 */

CKEDITOR.editorConfig = function( config ) {
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
	config.filebrowserBrowseUrl ='/hocphp/module6/radix/templates/admin/assets/ckfinder/ckfinder.html';
	config.filebrowserImageBrowseUrl ='/hocphp/module6/radix/templates/admin/assets/ckfinder/ckfinder.html?type=Images';
	config.filebrowserUploadUrl ='/hocphp/module6/radix/templates/admin/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files';
	config.filebrowserImageUploadUrl ='/hocphp/module6/radix/templates/admin/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images';

	// config.filebrowserBrowseUrl = "http://localhost/hocphp/module6/radix/templates/admin/assets/ckfinder/ckfinder.html";
    // config.filebrowserImageBrowseUrl = "http://localhost/hocphp/module6/radix/templates/admin/assets/ckfinder/ckfinder.html?type=Images";
    // config.filebrowserFlashBrowseUrl = "http://localhost/hocphp/module6/radix/templates/admin/assets/ckfinder/ckfinder.html?type=Flash";
    // config.filebrowserUploadUrl = "http://localhost/hocphp/module6/radix/templates/admin/assets/ckfinder/core/connector/aspx/connector.aspx?command=QuickUpload&type=Files";
    // config.filebrowserImageUploadUrl = "http://localhost/hocphp/module6/radix/templates/admin/assets/ckfinder/core/connector/aspx/connector.aspx?command=QuickUpload&type=Images";
    // config.filebrowserFlashUploadUrl = "http://localhost/hocphp/module6/radix/templates/admin/assets/ckfinder/core/connector/aspx/connector.aspx?command=QuickUpload&type=Flash";
};

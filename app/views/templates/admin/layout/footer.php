</div>
<footer class="main-footer">
    <strong>Copyright &copy; <?php echo date('Y'); ?> <a
            href="https://www.facebook.com/le.triet.353/">MT-DEV</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 3.2.0
    </div>
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
$.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/moment/moment.min.js"></script>
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script
    src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js">
</script>
<!-- Summernote -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script
    src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js">
</script>
<!-- AdminLTE App -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/js/adminlte.js"></script>

<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/ion-rangeslider/js/ion.rangeSlider.min.js"></script>

<!-- AdminLTE for demo purposes -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/js/pages/dashboard.js"></script>

<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/js/bootstrap-iconpicker.min.js"></script>

<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/js/jquery-menu-editor.min.js"></script>
<?php
// $body=getBody();
// $module=null;
// if (!empty($body['module'])){
//     $module=$body['module'];
// }
?>
<script type="text/javascript">
    let rootUrl='<?php // echo _WEB_HOST_ROOT; ?>';
    let prefixUrl='<?php // echo getPrefixLinkService($module); ?>'
</script>
<script src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/js/custom.js?ver=<?php echo rand(); ?>"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php
//foot(); 
?>

</body>

</html>
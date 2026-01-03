  </div>
  <script>
    function showForm(formId){
      document.getElementById("login-form").classList.add("d-none");
      document.getElementById("register-form").classList.add("d-none");
      document.getElementById("forgot-form").classList.add("d-none");
      document.getElementById(formId).classList.remove("d-none");
    }
  </script>

</body>
</html>
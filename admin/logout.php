<?php
  session_name('admin_session');
  session_start();
  session_destroy();
  echo "<script>window.location.href = '../index.php'</script>";
?>
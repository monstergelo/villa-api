<?php
	defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html lang="en">
<script>
  window.onload = function() {
    // similar behavior as clicking on a link
    document.location.href = "<?php echo $url; ?>"
  }
</script>
</html>
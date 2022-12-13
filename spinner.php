<div id="loader" class="center"></div>
<script>
    document.onreadystatechange = function() {
        if (document.readyState !== "complete") {
            document.querySelector(
            "body").style.visibility = "hidden";
            document.querySelector(
            "#loader").style.visibility = "visible";
        }else {
            document.querySelector(
            "#loader").style.visibility = "none";
            document.querySelector(
            "body").style.visibility = "visible";
        }
    }
</script>
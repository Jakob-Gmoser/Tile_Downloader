
<?php
echo ' 
<body onload=\'create_plots(' . $data . ')\'>
    <button id="reset_database_and_tiles">Reset Database and Tiles</button>

    <script> 
        document.getElementById("reset_database_and_tiles").addEventListener("click", function() {
            if (confirm("Möchten Sie wirklich fortfahren?")) {
                $.ajax({ 
                    type: "POST", 
                    url: "database.php",
                    success: function() {
                        window.location.reload();
                    }
                });
            } 
        });
    </script> 

    <script> 
        setInterval(function() {
            window.location.reload();
        }, 5000);
    </script> 

    <div class="container">
        <div class="row">
            <div class="center-block" id="pie_chart_downloads" style="width:50%;height:100%;"></div>
            <div class="center-block" id="pie_chart_source" style="width:50%;height:100%;"></div>
        </div>
    </div>
</body>
</html>
';
?>

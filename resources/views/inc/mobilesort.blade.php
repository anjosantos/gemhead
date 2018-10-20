@if(empty($mobilesort) == 0)
    <div id="mobilesortsidenav" class="mobilesortsidenav">
    <a href="javascript:void(0)" id="mobilesortclosebtn" class="closebtn">&times;</a>
    <a href="#">About</a>
    <a href="#">Services</a>
    <a href="#">Clients</a>
    <a href="#">Contact</a>
    </div>
    <div id="bgoverlay"></div>

    <script>
        $(document).ready(function(){
            $("#mobilesortopenbtn").click(function(){
                $("#mobilesortsidenav").css("width", "280px");
                $("#main").css("margin-right", "280px");
                $("#bgoverlay").show();
            });
            $("#mobilesortclosebtn").click(function(){
                $("#mobilesortsidenav").css("width", "0px");
                $("#main").css("margin-right", "0px");
                $("#bgoverlay").hide();
            });
            $("#bgoverlay").click(function(){
                $("#mobilesortsidenav").css("width", "0px");
                $("#main").css("margin-right", "0px");
                $("#bgoverlay").hide();
            });
        });
    </script>
@endif
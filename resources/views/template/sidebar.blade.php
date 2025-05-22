<div id="sidebar" class="sidebar responsive ace-save-state">
    <script type="text/javascript">
        try{ace.settings.loadState('sidebar')}catch(e){}
    </script>

    <div class="sidebar-shortcuts" id="sidebar-shortcuts">


    </div><!-- /.sidebar-shortcuts -->

    <ul class="nav nav-list">

        <li class="">
            <a href="/dashboard">
                <i class="menu-icon fa fa-tachometer"></i>
                <span class="menu-text"> Dashboard </span>
            </a>

            <b class="arrow"></b>
        </li>

        <li class="">
            <a href="/archive">
                <i class="menu-icon fa fa-book"></i>
                <span class="menu-text">Document Archive </span>
            </a>

            <b class="arrow"></b>
        </li>

        <li class="">
            <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-cogs"></i>
                <span class="menu-text"> Manage </span>

                <b class="arrow fa fa-angle-down"></b>
            </a>

            <b class="arrow"></b>

            <ul class="submenu nav-show" style="display: block">
                <li class="">
                @if($user->role == 'librarian')

                <li class="">
                    <a href="/users">
                        <i class="menu-icon fa fa-caret-right"></i>
                        Users
                    </a>
                </li>
                @endif

                @if($user->role == 'librarian')
                <li class="">
                    <a href="/course">
                        <i class="menu-icon fa fa-caret-right"></i>
                       Department
                    </a>
                </li>
                @endif
                <li class="">
                    <a href="/student">
                        <i class="menu-icon fa fa-caret-right"></i>
                        Students
                    </a>
                </li>
                @if($user->role == 'librarian')
                <li class="">
                    <a href="/dept-coordinator">
                        <i class="menu-icon fa fa-caret-right"></i>
                        Dept Coordinators
                    </a>

                </li>
                @endif

                <li class="">
                    <a href="/capstone-trash">
                        <i class="menu-icon fa fa-caret-right"></i>
                        Deleted Archives
                    </a>
                </li>


            </ul>
        </li>

        <li class="">
            <a href="/course-reports">
                <i class="menu-icon fa fa-book"></i>
                <span class="menu-text">Reports</span>
            </a>

            <b class="arrow"></b>
        </li>






    </ul><!-- /.nav-list -->


</div>

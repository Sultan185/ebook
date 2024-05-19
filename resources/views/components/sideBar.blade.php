    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="../../dist/img/user2-160x160.jpg" class="img-circle" alt="User Image" />
            </div>
            <div class="pull-left info">
                <p>{{auth('admin')->user()->name}}</p>
                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li class="header">كتيبي</li>

            <li class="treeview">
                <a href="{{ route('admin') }}">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                </a>
            </li>

            <li class="treeview">
                <a href="{{ route('admin.user') }}">
                    <i class="fas fa-users"></i> <!-- Changed icon class to represent users -->
                    <span>Users</span>
                </a>
            </li>

            <li class="treeview">
                <a href="#">
                    <i class="fa fa-book"></i>
                    <span>Book</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu">
                    <li><a href="{{ route('admin.book') }}"><i class="fa fa-circle-o"></i> Create book</a></li>
                    <li><a href="{{ route('admin.book.data') }}"><i class="fa fa-circle-o"></i> Books Data</a></li>
                </ul>
            </li>


            <li class="treeview">
                <a href="#">
                    <i class="fas fa-tags"></i>
                    <span>Category</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu">
                    <li><a href="{{ route('categories.create') }}"><i class="fa fa-circle-o"></i> Create Category</a>
                    </li>
                    <li><a href="{{ route('admin.categories.data') }}"><i class="fa fa-circle-o"></i> Caatgory data</a>
                    </li>
                </ul>
            </li>

            <li class="treeview">
                <a href="#">
                    <i class="fas fa-book-reader"></i> <!-- Changed icon class to represent an author -->
                    <span>Author</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu">
                    <li><a href="{{ route('authors.admin.create') }}"><i class="fa fa-circle-o"></i> Create Author</a>
                    </li>
                    <li><a href="{{ route('admin.authors') }}"><i class="fa fa-circle-o"></i> Authors</a></li>
                </ul>
            </li>
            <li class="treeview">
                <a href="{{route('admin.pagesData')}}">
                    <i class="fa fa-file"></i> <!-- Changed icon class here -->
                    <span>Pages</span>
                </a>
            </li>

            <li class="treeview active">
                <a href="{{ route('admin.rate.data') }}">
                    <i class="fa fa-star"></i>
                    <span>Rating</span>
                </a>
            </li>

            <li class="treeview">
                <a href="{{ route('ShowContact_us') }}">
                    <i class="fa fa-share"></i> <span>Contact</span>
                </a>

            </li>
        </ul>
    </section>

<header>
    <nav class="navbar navbar-light bg-light">
        <div class="container">
            <a href="{{ route('posts.index') }}" class="navbar-brand">投稿アプリ</a>

            <ul class="navbar-nav">
                @guest
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link">ログイン</a>
                    </li>
                @endguest
               
                @auth
                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>
</header>
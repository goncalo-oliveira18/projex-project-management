<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="public-token" content="{{ env('PUBLIC_ACCESS_TOKEN') }}">

        <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

        <!-- Styles -->
        <link href="{{ url('css/milligram.min.css') }}" rel="stylesheet">
        <link href="{{ url('css/app.css') }}" rel="stylesheet">
        <link href="{{ url('css/project.css') }}" rel="stylesheet">
        <link href="{{url('css/invite.css')}}" rel="stylesheet">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">

        @if (Request::is('account') || Request::is('account/edit') || Request::is('account/manage/*') || Request::is('project/*/projectMembers/*'))
            <link href="{{ url('css/account.css') }}" rel="stylesheet">
        @endif
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
        @if (Request::is('admin'))
            <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
        @endif
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script type="text/javascript">
            // Fix for Firefox autofocus CSS bug
            // See: http://stackoverflow.com/questions/18943276/html-5-autofocus-messes-up-css-loading/18945951#18945951
        </script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment@1.0.0"></script>

        <script type="text/javascript">
            window.userId = @json(Auth::check() ? Auth::user()->id : null);
            window.Laravel = {
                csrfToken: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            };
        </script>
        <script type="text/javascript" src={{ url('js/app.js') }} defer>
        </script>
        <script src="{{ asset('js/utils.js') }}" defer></script>
        <script src="https://js.pusher.com/7.0/pusher.min.js" defer></script>
        @if (Request::is('register'))
            <script type="text/javascript" src={{ url('js/register.js') }} defer>
            </script>
        @endif
        @if (Request::is('account'))
            <script src={{ asset('js/account.js') }} defer></script>
        @endif
        @if (Request::is('account/edit'))
            <script src={{ asset('js/register.js') }} defer></script>
            <script src={{ asset('js/accountEdit.js') }} defer></script>
        @endif
        @if (Request::is('account/manage/*'))
            <script src={{ asset('js/register.js') }} defer></script>
        @endif
        @if (Request::is('projects'))
            <script type="text/javascript" src={{ url('js/projectSearch.js') }} defer></script>
            <script type="text/javascript" src={{ url('js/createProject.js') }} defer></script>
            <script type="text/javascript" src={{ url('js/favouriteProject.js') }} defer></script>
            <script type="text/javascript" src="{{ asset('js/modal.js') }}" defer></script>
            <script type="text/javascript" src={{ url('js/search.js') }} defer></script>
        @endif
        @if (Request::is('admin'))
            <script type="text/javascript" src={{ url('js/projectSearch.js') }} defer></script>
            <script type="text/javascript" src={{ url('js/userSearch.js') }} defer></script>
            <script type="text/javascript" src={{ url('js/search.js') }} defer></script>
        @endif
        @if (Request::is('project/*') && !Request::is('project/*/projectMembers') && !Request::is('project/*/projectMembers/*') && !Request::is('project/*/forum') && !Request::is('project/*/timeline') && !Request::is('project/*/taskManagement'))
            <script type="text/javascript" src={{ url('js/search.js') }} defer></script>
            <script src="{{ asset('js/modal.js') }}" defer></script>
            <script src="{{ asset('js/taskSearch.js') }}" defer></script>
            <script src="{{ asset('js/task.js') }}" defer></script>
            <script src="{{ asset('js/sideBar.js') }}" defer></script>
        @endif
        @if (Request::is('project/*/projectMembers') && $isCoordinator )
            <script src="{{ asset('js/utils.js') }}" defer></script>
            <script src="{{ asset('js/projectMembersCoordinator.js') }}" defer></script>
        @endif
        @if (Request::is('project/*') && !Request::is('project/*/projectMembers') && !Request::is('project/*/projectMembers/*')  && !Request::is('project/*/forum')&& !Request::is('project/*/timeline')  && !Request::is('project/*/taskManagement') && $isCoordinator)
            <script type="text/javascript" src="{{ url('js/createTaskTable.js') }}" defer></script>
        @endif
        @if (Request::is('project/*/forum') )
            <script src="{{ asset('js/forum.js') }}" defer></script>
        @endif
        @if (Request::is('project/*/taskManagement') )
            <script src="{{ asset('js/taskManagement.js') }}" defer></script>
        @endif

    </head>
    <body>
    <main>
        <header>
            <div class="header">
                    @if (Auth::check())
                        <div class="logo">
                            <a href="{{ url('/projects') }}">
                                <img src="/assets/projex_logo.png" alt="ProjeX logo">
                            </a>
                        </div>

                    @if (Request::is('project/*'))
                        <h1 id="projectName">{{ $project->name }}</h1>
                    @endif
                    <div class="header-icons">
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle">
                                <i class="fas fa-envelope"></i>
                                @if($invitationCount > 0)
                                    <span id="invitationBadge" class="badge">{{ $invitationCount }}</span>
                                @endif
                            </a>
                            <div class="dropdown-content invitations-dropdown">
                                @if ($headerInvitations->isEmpty())
                                    <p>No new invitations.</p>
                                @else
                                    @foreach ($headerInvitations as $invitation)
                                        <div class="invitation-item">
                                            <p>{{ $invitation->getProject->name }}</p>
                                            <div class="invitation-actions">
                                                <form action="{{ route('invitation.accept', $invitation->id) }}" method="POST" class="accept-form">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="accept-btn" title="Accept"><i class="fas fa-check"></i></button>
                                                </form>
                                                <form action="{{ route('invitation.decline', $invitation->id) }}" method="POST" class="decline-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="decline-btn" title="Decline"><i class="fas fa-times"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                    <a href="{{ route('account.show') }}" class="see-all-invitations">See all Invitations...</a>
                                @endif
                            </div>
                        </div>
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle">
                                <i class="fas fa-bell"></i>
                                @if($notificationCount > 0)
                                    <span class="badge">{{ $notificationCount }}</span>
                                @endif
                            </a>
                            <div class="dropdown-content notifications-dropdown">
                                @if ($headerNotifications->isEmpty())
                                    <p>No new Notifications.</p>
                                @else
                                    @foreach ($headerNotifications as $notification)
                                        <div class="notification-item">
                                            <p>{{ $notification->description() }}</p>
                                            <div class="notification-actions">
                                                <form action="{{ route('notification.check', $notification->id) }}" method="POST" class="decline-form">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="accept-btn" title="Accept"><i class="fas fa-check"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                    <a href="{{ route('account.show') }}" class="see-all-invitations">See all notifications...</a>
                                @endif
                            </div>
                        </div>
                        <div class="profile-menu">
                            <nav class="profile-dropdown">
                            @if(Auth::user()->accountImage && file_exists(public_path(Auth::user()->accountImage->image)))
                                <a href="{{ url('/account') }}">
                                    <img src="{{ asset(Auth::user()->accountImage->image) }}" class="round-photo" alt="Profile Picture">
                                </a>
                            @else
                                <a href="{{ url('/account') }}">
                                    <img src="/assets/account/defaultUser.png" class="round-photo" alt="Profile Picture">
                                </a>
                            @endif
                                <ul class="dropdown-content">
                                    <li>{{ Auth::user()->username }}</li>
                                    <li><a href="{{ url('/logout') }}">Logout</a></li>
                                    @if (Auth::user()->admin)
                                        <li><a href="{{ route('admin.users') }}">Admin</a></li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>

                @else
                    <div class="logo">
                        <a href="{{ url('/') }}">
                            <img src="/assets/projex_logo.png" alt="ProjeX logo">
                        </a>
                    </div>
                    <div class="header-icons">
                        <a href="/login">Login</a>
                        <a href="/register">Sign up</a>
                    </div>
                @endif

            </div>
        </header>
        @if(session('message'))
            <section id="notification">
                <article class="{{session('message.type')}}">
                    @if (session('message.type') === 'success')
                        <i class="material-symbols-outlined green"> check_circle </i>
                    @elseif(session('message.type') === 'error')
                        <i class="material-symbols-outlined red"> error </i>
                    @endif
                    <p>{{session('message.text')}}</p>
                    <div class="notification-progress"></div>
                </article>
            </section>
        @endif
        <section id="content" {{Request::is('project/*') ? "class=project-page" : ""}}>
            @yield('content') 
        </section>
    </main>
    <footer>
        <div class="footer">
            <div class="logo" id="footerimage">
                <a href="{{ route('main.page') }}">
                    <img src="/assets/projex_logo.png" alt="ProjeX logo">
                </a>
            </div>
            <div class="links">
                <a href="{{ route('main.page') }}">Home Page</a>
                <br>
                <a href="{{ route('aboutUs.page') }}"> About ProjeX </a>
                <a href="/mainFeatures"></a>
            </div>

            <div class="contacts">
                <h4>Contacts</h4>
                <p>projex@projex.com</p>
            </div>
        </div>
    </footer>
    </body>
</html>
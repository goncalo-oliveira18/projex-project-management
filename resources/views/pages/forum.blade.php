@extends('layouts.app')

@section('content')
<script src="{{ asset('js/forum.js') }}" defer></script>

    <section class="forum-page">
        <div class="forum-container">
            <div class="forum-header">
                <h2>Forum Messages</h2>
            </div>
            <div class="forum-details">
                @include('partials.forumMessages', ['messages' => $forumMessages])
            </div>
            @if($isMember)
                <div class="forum-form">
                    <form id="forumMessageForm" method="POST" action="{{ route('forum.store', ['project' => $project->id]) }}">
                        @csrf
                        <textarea name="messageContent" id="messageContent" rows="4" placeholder="Type your message here..." required></textarea>
                        <button type="submit">Send</button>
                    </form>
                </div>
            @endif
        </div>
    </section>
@include('partials.sidebar', ['project' => $project, 'page' => 'forum'])
@endsection


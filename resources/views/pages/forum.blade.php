@extends('layouts.app')

@section('content')
    <div class="forum-container">
        <div class="forum-header">
            <h2>Forum Messages</h2>
        </div>
        <div id="project-container" data-project-id="{{ $project->id }}">
        <div class="forum-messages" id="forumMessages">
            @foreach($forumMessages as $message)
                <section class="forum-message">
                    <div class="message-header">
                        <div class="account-info">
                            @if($message->getAccount->accountImage && file_exists(public_path($message->getAccount->accountImage->image)))
                                <img src="{{ $message->account->accountImage->image }}" alt="Profile Picture">
                            @else
                                <img src="/assets/account/defaultUser.png" class="round-photo" alt="Profile Picture">
                            @endif
                            <p class="account-name">{{ $message->getAccount->name }}</p>
                        </div>
                        <p class="message-date">{{ $message->create_date->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="message-content">
                        <p>{{ $message->content }}</p>
                    </div>
                </section>
            @endforeach
        </div>

        <div class="forum-form">
            <form id="forumMessageForm" method="POST" action="{{ route('forum.store', ['project' => $project->id]) }}">
                @csrf
                <textarea name="messageContent" id="messageContent" rows="4" placeholder="Type your message here..." required></textarea>
                <button type="submit">Send</button>
            </form>
        </div>
    </div>
@endsection


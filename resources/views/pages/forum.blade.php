@extends('layouts.app')

@section('content')
    <div class="forum-container">
        <h1>Forum for Project: {{ $project->name }}</h1>

        <!-- Forum Messages -->
        <div id="forum-messages">
            @foreach($forumMessages as $message)
                <section class="forum-message">
                    <p><strong>User:</strong> {{ $message->account }}</p>
                    <p><strong>Content:</strong> {{ $message->content }}</p>
                    <p class="timestamp">{{ $message->create_date }}</p>
                </section>
            @endforeach
        </div>

        <!-- Create Message Form -->
        <form id="message-form" method="POST" action="{{ route('forum.store', ['project' => $project->id]) }}">
            @csrf
            <textarea name="content" id="content" rows="4" placeholder="Type your message here..." required></textarea>
            <button type="submit">Post Message</button>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        const forumMessagesContainer = document.getElementById('forum-messages');
        const projectId = {{ $project->id }};

        // Polling for new messages every 5 seconds
        setInterval(async () => {
            try {
                const response = await fetch(`/project/${projectId}/forum/messages`);
                if (response.ok) {
                    const messages = await response.json();
                    forumMessagesContainer.innerHTML = '';
                    messages.forEach(message => {
                        forumMessagesContainer.innerHTML += `
                        <section class="forum-message">
                            <p><strong>User:</strong> ${message.account}</p>
                            <p><strong>Content:</strong> ${message.content}</p>
                            <p class="timestamp">${message.create_date}</p>
                        </section>`;
                    });
                }
            } catch (error) {
                console.error('Error fetching forum messages:', error);
            }
        }, 5000);

        // Submit new message without refreshing
        document.getElementById('message-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const content = document.getElementById('content').value;

            try {
                const response = await fetch(`/project/${projectId}/forum`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ content })
                });

                if (response.ok) {
                    document.getElementById('content').value = '';
                } else {
                    console.error('Error posting message:', response.statusText);
                }
            } catch (error) {
                console.error('Error submitting message:', error);
            }
        });
    </script>
@endsection

@section('styles')
    <style>
        .forum-container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .forum-container h1 {
            text-align: center;
            color: #333;
        }

        #forum-messages {
            margin-top: 20px;
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px;
            background-color: #fff;
        }

        .forum-message {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }

        .forum-message p {
            margin: 0 0 5px;
            color: #555;
        }

        .forum-message .timestamp {
            font-size: 0.85rem;
            color: #999;
        }

        #message-form {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
        }

        #message-form textarea {
            resize: none;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }

        #message-form button {
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
        }

        #message-form button:hover {
            background-color: #0056b3;
        }
    </style>
@endsection

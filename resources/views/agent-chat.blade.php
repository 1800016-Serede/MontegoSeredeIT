<?php $page="agent-chat";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'messages'])
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <div class="customer-chat">
                        <div class="row chat-window">
                            <!-- Chat User List -->
                            <div class="col-lg-4 chat-cont-left">
                                <div class="card mb-0 flex-fill">
                                    <div class="chat-header">
                                        <div class="mb-3 d-flex justify-content-between align-items-center">
                                            <h6>Conversations</h6>
                                            <span class="badge bg-primary">{{ $conversations->count() }}</span>
                                        </div>
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
                                                <i class="isax isax-search-normal-14"></i>
                                            </span>
                                            <input type="text" class="form-control form-control-md" placeholder="Search conversations..." id="searchConversations">
                                        </div>
                                    </div>
                                    <div class="card-body chat-users-list chat-scroll pt-0">
                                        @forelse($conversations as $conversation)
                                            <a href="{{ route('agent.chat', ['user' => $conversation->id]) }}" 
                                               class="d-flex justify-content-between chat-member mb-3 conversation-item {{ $activeConversation && $activeConversation->id == $conversation->id ? 'active' : '' }}"
                                               data-user-id="{{ $conversation->id }}">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-lg {{ $conversation->is_online ?? false ? 'online' : '' }} flex-shrink-0 me-2">
                                                        <img src="{{ $conversation->avatar ? asset($conversation->avatar) : URL::asset('build/img/users/user-43.jpg') }}" alt="{{ $conversation->name }}">
                                                    </div>
                                                    <div>
                                                        <h6 class="fs-16 fw-medium mb-1">{{ $conversation->name }}</h6>
                                                        <p class="fs-14 text-gray-6 text-truncate" style="max-width: 150px;">
                                                            @if($conversation->latest_message)
                                                                {{ Str::limit($conversation->latest_message->message, 30) }}
                                                            @else
                                                                No messages yet
                                                            @endif
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="text-end">
                                                        <p class="mb-1 fs-14 text-gray-6">
                                                            @if($conversation->latest_message)
                                                                {{ $conversation->latest_message->created_at->diffForHumans(null, true) }}
                                                            @endif
                                                        </p>
                                                        @if($conversation->unread_count > 0)
                                                            <div class="d-flex justify-content-end">
                                                                <span class="msg-count badge badge-primary d-flex align-items-center justify-content-center rounded-circle">{{ $conversation->unread_count }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </a>
                                        @empty
                                            <div class="text-center py-5">
                                                <i class="isax isax-message-square5 fs-48 text-muted"></i>
                                                <p class="text-muted mt-3">No conversations yet</p>
                                                <p class="text-muted fs-14">Messages from customers will appear here</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                            <!-- /Chat User List -->

                            <!-- Chat Content -->
                            <div class="col-lg-8 chat-cont-right chat-window-long">
                                @if($activeConversation)
                                    <div class="card chat-window mb-0 shadow-none flex-fill">
                                        <div class="card-header border-0">
                                            <div class="msg_head">
                                                <div class="d-flex bd-highlight align-items-center">
                                                    <a id="back_user_list" href="javascript:void(0)" class="back-user-list d-lg-none">
                                                        <i class="fas fa-chevron-left"></i>
                                                    </a>
                                                    <div class="avatar avatar-lg {{ $activeConversation->is_online ?? false ? 'online' : '' }} flex-shrink-0 me-2">
                                                        <img src="{{ $activeConversation->avatar ? asset($activeConversation->avatar) : URL::asset('build/img/users/user-43.jpg') }}" alt="{{ $activeConversation->name }}">
                                                    </div>
                                                    <div>
                                                        <h6 class="fs-16 fw-medium mb-1">{{ $activeConversation->name }}</h6>
                                                        <p class="fs-14">{{ $activeConversation->email }}</p>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center send-action">
                                                    <a href="#" class="btn chat-search-btn send-action-btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Search">
                                                        <i class="isax isax-search-normal-14"></i>
                                                    </a>
                                                    <a class="btn no-bg send-action-btn rounded-circle" href="#" data-bs-toggle="dropdown">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end p-3">
                                                        <li><a href="{{ route('agent.dashboard') }}" class="dropdown-item"><i class="isax isax-close-circle me-2"></i>Close Chat</a></li>
                                                        <li><a href="#" class="dropdown-item"><i class="fa-solid fa-volume-xmark me-2"></i>Mute Notification</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body msg_card_body chat-scroll" id="chatMessages">
                                            <ul class="list-unstyled" id="messageList">
                                                @php $lastDate = null; @endphp
                                                @forelse($messages as $message)
                                                    @php 
                                                        $messageDate = $message->created_at->format('Y-m-d');
                                                        $isOwnMessage = $message->sender_id == auth()->id();
                                                    @endphp
                                                    
                                                    @if($lastDate !== $messageDate)
                                                        <li class="text-center day-badge mb-4">
                                                            <span class="badge badge-light badge-md text-gray-9 fw-normal fs-14 rounded-pill mx-auto">
                                                                {{ $message->created_at->isToday() ? 'Today' : ($message->created_at->isYesterday() ? 'Yesterday' : $message->created_at->format('M d, Y')) }}
                                                            </span>
                                                        </li>
                                                        @php $lastDate = $messageDate; @endphp
                                                    @endif
                                                    
                                                    @if($isOwnMessage)
                                                        {{-- Sent Message --}}
                                                        <li class="sent-message-group">
                                                            <ul>
                                                                <li class="media sent d-flex align-items-end">
                                                                    <div class="media-body flex-grow-1">
                                                                        <div class="msg-box">
                                                                            <div class="d-flex align-items-center justify-content-end mb-1">
                                                                                <div>
                                                                                    <h6 class="fs-16 fw-normal d-flex align-items-center">{{ auth()->user()->name }}</h6>
                                                                                    <div class="d-flex justify-content-end">
                                                                                        <p class="fs-12">{{ $message->created_at->format('h:i A') }} 
                                                                                            @if($message->is_read)
                                                                                                <i class="ms-1 text-success fa-solid fa-check-double"></i>
                                                                                            @else
                                                                                                <i class="ms-1 fa-solid fa-check"></i>
                                                                                            @endif
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ms-2">
                                                                                    <img src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : URL::asset('build/img/users/user-43.jpg') }}" alt="image" class="avatar avatar-lg">
                                                                                </div>
                                                                            </div>
                                                                            <div class="position-relative">
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="sent-message">
                                                                                        <p class="fs-14">{{ $message->message }}</p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                    @else
                                                        {{-- Received Message --}}
                                                        <li class="media received">
                                                            <div class="d-flex align-items-center mb-1">
                                                                <div class="avatar avatar-lg flex-shrink-0 me-2">
                                                                    <img src="{{ $message->sender->avatar ? asset($message->sender->avatar) : URL::asset('build/img/users/user-43.jpg') }}" alt="{{ $message->sender->name }}">
                                                                </div>
                                                                <div>
                                                                    <h6 class="fs-16 fw-normal d-flex align-items-center">{{ $message->sender->name }}</h6>
                                                                    <div class="d-flex justify-content-start">
                                                                        <p class="fs-12">{{ $message->created_at->format('h:i A') }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="media-body flex-grow-1">
                                                                <div class="msg-box">
                                                                    <div class="position-relative">
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="received-message me-2">
                                                                                <p class="fs-14">{{ $message->message }}</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    @endif
                                                @empty
                                                    <li class="text-center py-5" id="noMessagesPlaceholder">
                                                        <i class="isax isax-message-text5 fs-48 text-muted"></i>
                                                        <p class="text-muted mt-3">No messages in this conversation</p>
                                                        <p class="text-muted fs-14">Start the conversation by sending a message below</p>
                                                    </li>
                                                @endforelse
                                            </ul>
                                        </div>
                                        <div class="card-footer border-0">
                                            <form id="messageForm" action="{{ route('agent.chat.send') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="receiver_id" value="{{ $activeConversation->id }}">
                                                <div class="d-flex align-items-center">
                                                    <div class="d-flex align-items-center chat-input-icons">
                                                        <div class="form-item emoj-action-foot">
                                                            <a href="javascript:void(0);" class="action-circle"><i class="fa-regular fa-face-smile"></i></a>
                                                        </div>
                                                    </div>
                                                    <div class="chat-input me-2 flex-grow-1">
                                                        <input type="text" name="message" class="form-control" placeholder="Type your message here..." id="messageInput" required autocomplete="off">
                                                    </div>
                                                    <div>
                                                        <button type="submit" class="btn btn-primary btn_send" id="sendBtn">
                                                            <i class="isax isax-send-25 text-white" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    {{-- No Conversation Selected --}}
                                    <div class="card chat-window mb-0 shadow-none flex-fill">
                                        <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 500px;">
                                            <div class="text-center">
                                                <i class="isax isax-message-square5 fs-64 text-muted"></i>
                                                <h5 class="mt-3 text-muted">Select a conversation</h5>
                                                <p class="text-muted fs-14">Choose a conversation from the list to view messages</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <!-- /Chat Content -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <style>
        .chat-member.active {
            background: #f0f7ff;
            border-radius: 8px;
        }
        .chat-member:hover {
            background: #f8f9fa;
            border-radius: 8px;
        }
        .msg-count {
            width: 20px;
            height: 20px;
            font-size: 11px;
        }
        .chat-scroll {
            max-height: 400px;
            overflow-y: auto;
        }
        #chatMessages {
            max-height: 450px;
        }
    </style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Scroll to bottom of messages
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            // Search conversations
            const searchInput = document.getElementById('searchConversations');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const query = this.value.toLowerCase();
                    document.querySelectorAll('.conversation-item').forEach(function(item) {
                        const name = item.querySelector('h6').textContent.toLowerCase();
                        item.style.display = name.includes(query) ? '' : 'none';
                    });
                });
            }

            // Handle message form submission via AJAX
            const messageForm = document.getElementById('messageForm');
            if (messageForm) {
                messageForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const messageInput = document.getElementById('messageInput');
                    const message = messageInput.value.trim();
                    
                    if (!message) return;

                    const sendBtn = document.getElementById('sendBtn');
                    sendBtn.disabled = true;

                    fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            receiver_id: document.querySelector('input[name="receiver_id"]').value,
                            message: message
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Clear input
                            messageInput.value = '';
                            
                            // Remove "no messages" placeholder if exists
                            const placeholder = document.getElementById('noMessagesPlaceholder');
                            if (placeholder) {
                                placeholder.remove();
                            }

                            // Add the new message to the list
                            const messageList = document.getElementById('messageList');
                            const now = new Date();
                            const timeStr = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
                            
                            const newMessage = document.createElement('li');
                            newMessage.className = 'sent-message-group';
                            newMessage.innerHTML = `
                                <ul>
                                    <li class="media sent d-flex align-items-end">
                                        <div class="media-body flex-grow-1">
                                            <div class="msg-box">
                                                <div class="d-flex align-items-center justify-content-end mb-1">
                                                    <div>
                                                        <h6 class="fs-16 fw-normal d-flex align-items-center">{{ auth()->user()->name }}</h6>
                                                        <div class="d-flex justify-content-end">
                                                            <p class="fs-12">${timeStr} <i class="ms-1 fa-solid fa-check"></i></p>
                                                        </div>
                                                    </div>
                                                    <div class="ms-2">
                                                        <img src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : URL::asset('build/img/users/user-43.jpg') }}" alt="image" class="avatar avatar-lg">
                                                    </div>
                                                </div>
                                                <div class="position-relative">
                                                    <div class="d-flex align-items-center">
                                                        <div class="sent-message">
                                                            <p class="fs-14">${message}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            `;
                            messageList.appendChild(newMessage);
                            
                            // Scroll to bottom
                            chatMessages.scrollTop = chatMessages.scrollHeight;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Failed to send message. Please try again.');
                    })
                    .finally(() => {
                        sendBtn.disabled = false;
                        messageInput.focus();
                    });
                });
            }

            // Allow Enter key to send message
            const messageInput = document.getElementById('messageInput');
            if (messageInput) {
                messageInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        messageForm.dispatchEvent(new Event('submit'));
                    }
                });
            }
        });
    </script>
    @endpush

@endsection

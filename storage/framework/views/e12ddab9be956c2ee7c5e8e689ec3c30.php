<?php $__env->startSection('title', 'AI Coach'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">AI Quit Coach</h1>
        <p class="text-muted mb-0">Get support, tips, and motivation 24/7</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card" style="height: 620px; display: flex; flex-direction: column;">
            <!-- Chat header -->
            <div class="card-header bg-primary text-white rounded-top-4 border-0 py-3 px-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center"
                         style="width:40px;height:40px;font-size:1.2rem">🤖</div>
                    <div>
                        <div class="fw-semibold">QuitBuddy AI Coach</div>
                        <div class="small opacity-75">Always here to help you quit</div>
                    </div>
                    <div class="ms-auto">
                        <span class="badge bg-success">Online</span>
                    </div>
                </div>
            </div>

            <!-- Messages area -->
            <div id="chatMessages"
                 class="flex-grow-1 overflow-y-auto p-4"
                 style="overflow-y: auto; background: #fafafa;">

                <!-- Welcome message -->
                <div class="d-flex mb-3">
                    <div class="chat-bubble assistant">
                        👋 Hi there! I'm your QuitBuddy AI Coach. I'm here to support you on your quit-smoking journey.<br><br>
                        Whether you're having a craving, need motivation, or just want to talk — I'm here! How can I help you today?
                    </div>
                </div>

                <div id="typingIndicator" class="d-none">
                    <div class="chat-bubble assistant" style="width: 70px;">
                        <span class="typing-dot">●</span>
                        <span class="typing-dot">●</span>
                        <span class="typing-dot">●</span>
                    </div>
                </div>
            </div>

            <!-- Disclaimer -->
            <div class="px-4 py-2 bg-warning bg-opacity-10 border-top border-warning border-opacity-25">
                <small class="text-warning-emphasis">
                    <i class="bi bi-info-circle me-1"></i>
                    <strong>Note:</strong> This is not medical advice. Consult a healthcare provider for medical concerns.
                </small>
            </div>

            <!-- Input area -->
            <div class="card-footer bg-white border-top rounded-bottom-4 p-3">
                <div class="d-flex gap-2">
                    <input type="text"
                           id="chatInput"
                           class="form-control"
                           placeholder="Type a message... (e.g. 'I'm having a craving')"
                           maxlength="500"
                           autocomplete="off">
                    <button id="sendBtn" class="btn btn-primary px-4" onclick="sendMessage()">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>

                <!-- Quick prompts -->
                <div class="mt-2 d-flex flex-wrap gap-1">
                    <button class="btn btn-sm btn-outline-secondary" onclick="quickPrompt('I\'m having a craving right now')">
                        😤 Craving
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="quickPrompt('Give me a motivational message')">
                        💪 Motivate me
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="quickPrompt('What are healthy alternatives to smoking?')">
                        🌿 Alternatives
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="quickPrompt('I slipped up and smoked. What should I do?')">
                        😞 I slipped up
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const chatMessages = document.getElementById('chatMessages');
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');
    const typingIndicator = document.getElementById('typingIndicator');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Conversation history for context
    let history = [];

    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function appendMessage(role, content) {
        const div = document.createElement('div');
        div.className = `d-flex mb-3 ${role === 'user' ? 'justify-content-end' : ''}`;

        const bubble = document.createElement('div');
        bubble.className = `chat-bubble ${role}`;
        bubble.textContent = content;

        div.appendChild(bubble);
        chatMessages.insertBefore(div, typingIndicator);
        scrollToBottom();

        return div;
    }

    function setLoading(loading) {
        sendBtn.disabled = loading;
        chatInput.disabled = loading;
        typingIndicator.classList.toggle('d-none', !loading);
        scrollToBottom();
    }

    async function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;

        chatInput.value = '';
        appendMessage('user', message);
        setLoading(true);

        try {
            const response = await fetch('<?php echo e(route("chat.send")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message, history }),
            });

            if (!response.ok) throw new Error('Network error');

            const data = await response.json();
            const reply = data.reply || 'I\'m here for you! Keep going!';

            appendMessage('assistant', reply);

            // Update history (keep last 10 exchanges = 20 messages)
            history.push({ role: 'user', content: message });
            history.push({ role: 'assistant', content: reply });
            if (history.length > 20) history = history.slice(-20);

        } catch (err) {
            appendMessage('assistant', 'Sorry, I had trouble connecting. Please try again in a moment! Remember: you can do this! 💪');
        } finally {
            setLoading(false);
            chatInput.focus();
        }
    }

    function quickPrompt(text) {
        chatInput.value = text;
        sendMessage();
    }

    // Send on Enter
    chatInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    scrollToBottom();
</script>

<style>
    .typing-dot {
        animation: blink 1.4s infinite;
        font-size: 0.6rem;
        margin: 0 1px;
    }
    .typing-dot:nth-child(2) { animation-delay: .2s; }
    .typing-dot:nth-child(3) { animation-delay: .4s; }
    @keyframes blink {
        0%, 80%, 100% { opacity: 0.2; }
        40% { opacity: 1; }
    }
    .rounded-top-4 { border-radius: 16px 16px 0 0 !important; }
    .rounded-bottom-4 { border-radius: 0 0 16px 16px !important; }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\lytho\Downloads\quitbuddy_fixed_v2\quitbuddy\resources\views/chat/index.blade.php ENDPATH**/ ?>
<div class="chat-widget" id="chatWidget">
    <div class="chat-widget-panel d-none" id="chatPanel">
        <div class="chat-widget-header">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-chat-dots-fill"></i>
                <span>{{ __('site.chat.title') }}</span>
            </div>
            <button type="button" class="btn-close btn-close-white btn-sm" id="chatClose" aria-label="Close chat"></button>
        </div>
        <div class="chat-widget-body" id="chatBody">
            <div class="chat-message chat-message-bot">
                <div class="chat-avatar"><i class="bi bi-person-badge"></i></div>
                <div class="chat-bubble">{{ __('site.chat.welcome') }}</div>
            </div>
        </div>
        <div class="chat-widget-footer">
            <form id="chatForm" class="d-flex gap-2">
                <input type="text"
                       class="form-control form-control-sm"
                       id="chatInput"
                       placeholder="{{ __('site.chat.placeholder') }}"
                       autocomplete="off">
                <button type="submit" class="btn btn-teak btn-sm">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
        </div>
    </div>

    <button type="button" class="chat-widget-toggle" id="chatToggle" aria-label="Open chat">
        <i class="bi bi-chat-left-text-fill"></i>
    </button>
</div>

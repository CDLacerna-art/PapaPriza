<script setup>
import { computed, nextTick, onBeforeUnmount, ref } from 'vue';

const SUGGESTIONS = [
    "What's on the menu?",
    'Which pizza has no seafood?',
    'How do I order?',
];

const SAFE_ASSISTANT_UNAVAILABLE_MESSAGES = new Set([
    'The assistant cannot connect right now. Please try again shortly.',
    'The assistant is temporarily busy due to high demand. Please try again shortly.',
    'The assistant has reached a request limit. Please try again later.',
    'The assistant is busy right now. You can still browse the menu or contact us.',
]);

const GENERIC_ASSISTANT_UNAVAILABLE_MESSAGE =
    'The assistant is busy right now. You can still browse the menu or contact us.';

const INITIAL_GREETING = {
    id: 'greeting',
    role: 'assistant',
    text: "Hi! I'm the PapaPriza AI Menu Assistant. Ask me about our pizzas, prices, or how to order!",
};

const isOpen = ref(false);
const inputText = ref('');
const isLoading = ref(false);
const errorMessage = ref('');
const lastFailedMessage = ref('');
const messages = ref([{ ...INITIAL_GREETING }]);

const launcherRef = ref(null);
const inputRef = ref(null);
const messagesEndRef = ref(null);

const hasUserMessages = computed(() =>
    messages.value.some((msg) => msg.role === 'user')
);

function getCsrfToken() {
    return (
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content') || ''
    );
}

async function scrollToBottom() {
    await nextTick();
    messagesEndRef.value?.scrollIntoView({ behavior: 'smooth', block: 'end' });
}

function handleGlobalKeydown(event) {
    if (event.key === 'Escape' && isOpen.value) {
        closePanel();
    }
}

async function openPanel() {
    isOpen.value = true;
    window.addEventListener('keydown', handleGlobalKeydown);
    await nextTick();
    inputRef.value?.focus();
    await scrollToBottom();
}

async function closePanel() {
    isOpen.value = false;
    window.removeEventListener('keydown', handleGlobalKeydown);
    await nextTick();
    launcherRef.value?.focus();
}

function togglePanel() {
    if (isOpen.value) {
        closePanel();
    } else {
        openPanel();
    }
}

function clearChat() {
    messages.value = [{ ...INITIAL_GREETING }];
    errorMessage.value = '';
    lastFailedMessage.value = '';
    inputText.value = '';
    nextTick(() => {
        inputRef.value?.focus();
    });
}

function buildHistoryPayload(excludedQuestion = null) {
    // Only send recent non-greeting turns (max 6) with role and text only.
    const turns = messages.value.filter((msg) => msg.id !== 'greeting');
    const latestTurn = turns[turns.length - 1];

    if (
        excludedQuestion !== null &&
        latestTurn?.role === 'user' &&
        latestTurn.text === excludedQuestion
    ) {
        turns.pop();
    }

    return turns
        .slice(-6)
        .map((msg) => ({
            role: msg.role === 'user' ? 'user' : 'model',
            text: msg.text,
        }));
}

async function sendMessage(presetText = null, isRetry = false) {
    if (isLoading.value) {
        return;
    }

    const question = (
        typeof presetText === 'string' ? presetText : inputText.value
    ).trim();

    if (!question) {
        errorMessage.value = 'Please type a question before sending.';
        inputRef.value?.focus();
        return;
    }

    if (question.length > 300) {
        errorMessage.value =
            'Your question is too long. Please keep it under 300 characters.';
        inputRef.value?.focus();
        return;
    }

    errorMessage.value = '';
    lastFailedMessage.value = '';

    const history = buildHistoryPayload(isRetry ? question : null);

    if (!isRetry) {
        messages.value.push({
            id: `user-${Date.now()}-${Math.random()}`,
            role: 'user',
            text: question,
        });
        inputText.value = '';
    }

    isLoading.value = true;
    await scrollToBottom();

    try {
        const response = await fetch('/assistant/ask', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify({
                message: question,
                history,
            }),
        });

        let data = {};
        try {
            data = await response.json();
        } catch {
            data = {};
        }

        if (!response.ok) {
            if (response.status === 429) {
                throw new Error(
                    'You have sent too many questions in a row. Please wait a minute and try again.'
                );
            }
            if (response.status === 422) {
                throw new Error(
                    data.message ||
                        'Please enter a valid question under 300 characters.'
                );
            }
            if (response.status === 419) {
                throw new Error(
                    'Your session expired. Please refresh the page and try again.'
                );
            }
            if (response.status === 503) {
                const safeMessage =
                    typeof data.message === 'string' &&
                    SAFE_ASSISTANT_UNAVAILABLE_MESSAGES.has(data.message)
                        ? data.message
                        : GENERIC_ASSISTANT_UNAVAILABLE_MESSAGE;

                throw new Error(safeMessage);
            }
            throw new Error(GENERIC_ASSISTANT_UNAVAILABLE_MESSAGE);
        }

        const replyText =
            typeof data.reply === 'string' && data.reply.trim() !== ''
                ? data.reply.trim()
                : 'Sorry, I could not generate a reply. Please try again or visit our Contact page.';

        messages.value.push({
            id: `assistant-${Date.now()}-${Math.random()}`,
            role: 'assistant',
            text: replyText,
        });
    } catch (error) {
        lastFailedMessage.value = question;
        errorMessage.value =
            error?.message ||
            'Could not reach the menu assistant. Please check your connection and try again.';
    } finally {
        isLoading.value = false;
        await scrollToBottom();
    }
}

function handleFormSubmit(event) {
    if (event?.isComposing) {
        return;
    }
    sendMessage();
}

function retryLastMessage() {
    if (!lastFailedMessage.value || isLoading.value) {
        return;
    }
    sendMessage(lastFailedMessage.value, true);
}

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleGlobalKeydown);
});
</script>

<template>
    <div class="ai-widget">
        <section
            v-if="isOpen"
            id="papapriza-ai-panel"
            class="ai-panel"
            role="dialog"
            aria-modal="false"
            aria-labelledby="ai-panel-title"
        >
            <header class="ai-header">
                <div class="ai-header-text">
                    <h2 id="ai-panel-title" class="ai-title">
                        PapaPriza AI Assistant
                    </h2>
                    <p class="ai-subtitle">AI menu helper • Menu &amp; ordering</p>
                </div>

                <div class="ai-header-actions">
                    <button
                        type="button"
                        class="ai-header-btn"
                        @click="clearChat"
                    >
                        Clear chat
                    </button>
                    <button
                        type="button"
                        class="ai-header-btn ai-close-btn"
                        aria-label="Close chat"
                        @click="closePanel"
                    >
                        &times;
                    </button>
                </div>
            </header>

            <div
                class="ai-messages"
                role="log"
                aria-live="polite"
                aria-relevant="additions"
            >
                <div
                    v-for="msg in messages"
                    :key="msg.id"
                    class="ai-message-row"
                    :class="
                        msg.role === 'user'
                            ? 'ai-message-user'
                            : 'ai-message-assistant'
                    "
                >
                    <div class="ai-bubble">
                        <span class="ai-sender">
                            {{ msg.role === 'user' ? 'You' : 'PapaPriza AI' }}
                        </span>
                        <p class="ai-text">{{ msg.text }}</p>
                    </div>
                </div>

                <div
                    v-if="!hasUserMessages && !isLoading"
                    class="ai-chips"
                    aria-label="Suggested questions"
                >
                    <button
                        v-for="chip in SUGGESTIONS"
                        :key="chip"
                        type="button"
                        class="ai-chip"
                        @click="sendMessage(chip)"
                    >
                        {{ chip }}
                    </button>
                </div>

                <div v-if="isLoading" class="ai-typing" role="status">
                    Typing...
                </div>

                <div v-if="errorMessage" class="ai-error" role="alert">
                    <div class="ai-error-body">
                        <span aria-hidden="true">⚠</span>
                        <span>{{ errorMessage }}</span>
                    </div>
                    <button
                        v-if="lastFailedMessage"
                        type="button"
                        class="ai-retry-btn"
                        :disabled="isLoading"
                        @click="retryLastMessage"
                    >
                        Retry
                    </button>
                </div>

                <div ref="messagesEndRef" />
            </div>

            <form class="ai-input-area" @submit.prevent="handleFormSubmit">
                <label for="papapriza-ai-input" class="sr-only-label">
                    Ask a question about the PapaPriza menu
                </label>
                <input
                    id="papapriza-ai-input"
                    ref="inputRef"
                    v-model="inputText"
                    type="text"
                    class="ai-input"
                    maxlength="300"
                    placeholder="Ask about pizzas, prices, ordering..."
                    autocomplete="off"
                    :disabled="isLoading"
                />
                <button
                    type="submit"
                    class="ai-send-btn"
                    :disabled="isLoading || !inputText.trim()"
                >
                    Send
                </button>
            </form>
        </section>

        <button
            ref="launcherRef"
            type="button"
            class="ai-launcher"
            aria-label="Ask PapaPriza AI"
            :aria-expanded="String(isOpen)"
            aria-controls="papapriza-ai-panel"
            @click="togglePanel"
        >
            <svg
                v-if="!isOpen"
                class="ai-launcher-icon"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path
                    d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"
                />
            </svg>
            <span v-else class="ai-launcher-close" aria-hidden="true">&times;</span>
        </button>
    </div>
</template>

<style scoped>
.ai-widget {
    position: fixed;
    right: max(12px, env(safe-area-inset-right, 0px));
    bottom: max(12px, env(safe-area-inset-bottom, 0px));
    z-index: 9000;
    font-family: var(--font-body, system-ui, -apple-system, "Segoe UI", sans-serif);
    color: var(--color-text, #4a3038);
}

.ai-launcher {
    width: 58px;
    height: 58px;
    min-width: 44px;
    min-height: 44px;
    border-radius: 50%;
    border: 2px solid #ffffff;
    background-color: var(--color-brand, #a83f68);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 8px 24px rgba(107, 63, 76, 0.35);
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.ai-launcher:hover {
    background-color: var(--color-brand-hover, #8f3257);
    transform: translateY(-2px);
}

.ai-launcher:focus-visible {
    outline: 3px solid var(--color-text, #4a3038);
    outline-offset: 3px;
}

.ai-launcher-icon {
    width: 26px;
    height: 26px;
}

.ai-launcher-close {
    font-size: 28px;
    line-height: 1;
    font-weight: 600;
}

.ai-panel {
    position: fixed;
    right: max(12px, env(safe-area-inset-right, 0px));
    bottom: 90px;
    width: 360px;
    max-width: calc(100vw - 32px);
    height: 490px;
    max-height: calc(100vh - 120px);
    background-color: #ffffff;
    border: 2px solid #d85b87;
    border-radius: 20px;
    box-shadow: 0 14px 36px rgba(107, 63, 76, 0.22);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.ai-header {
    background-color: var(--color-brand, #a83f68);
    color: #ffffff;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.ai-header-text {
    min-width: 0;
}

.ai-title {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.25;
}

.ai-subtitle {
    margin: 2px 0 0;
    font-size: 12px;
    color: #fff5f8;
    line-height: 1.2;
}

.ai-header-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}

.ai-header-btn {
    background-color: #ffffff;
    color: #4a3038;
    border: 1px solid #f3d5df;
    border-radius: 22px;
    padding: 8px 12px;
    min-height: 44px;
    min-width: 44px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.ai-header-btn:hover {
    background-color: #f3d5df;
}

.ai-close-btn {
    min-width: 44px;
    min-height: 44px;
    font-size: 22px;
    line-height: 1;
    padding: 6px 10px;
}

.ai-header-btn:focus-visible,
.ai-chip:focus-visible,
.ai-retry-btn:focus-visible,
.ai-send-btn:focus-visible,
.ai-input:focus-visible {
    outline: 3px solid #a83f68;
    outline-offset: 2px;
}

.ai-header-btn:focus-visible {
    outline-color: #ffffff;
}

.ai-messages {
    flex: 1;
    overflow-y: auto;
    padding: 14px;
    background-color: #fff5f8;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.ai-message-row {
    display: flex;
    flex-direction: column;
}

.ai-message-user {
    align-items: flex-end;
}

.ai-message-assistant {
    align-items: flex-start;
}

.ai-bubble {
    max-width: 86%;
    padding: 10px 14px;
    border-radius: 14px;
    font-size: 14px;
    line-height: 1.5;
    word-wrap: break-word;
    white-space: pre-wrap;
}

.ai-message-assistant .ai-bubble {
    background-color: #ffffff;
    color: #4a3038;
    border: 1px solid #f3d5df;
    border-bottom-left-radius: 4px;
}

.ai-message-user .ai-bubble {
    background-color: #a83f68;
    color: #ffffff;
    border-bottom-right-radius: 4px;
}

.ai-sender {
    display: block;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 3px;
    opacity: 0.92;
}

.ai-text {
    margin: 0;
}

.ai-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 4px;
}

.ai-chip {
    background-color: #f3d5df;
    color: #4a3038;
    border: 1px solid #a83f68;
    border-radius: 22px;
    padding: 10px 14px;
    min-height: 44px;
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-align: left;
    transition: background-color 0.2s ease;
}

.ai-chip:hover {
    background-color: #eab9c9;
}

.ai-typing {
    align-self: flex-start;
    background-color: #f3d5df;
    color: #4a3038;
    padding: 8px 12px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
}

.ai-error {
    background-color: #fde8e8;
    color: #8a1c13;
    border: 1px solid #f5b5b5;
    border-radius: 12px;
    padding: 10px 12px;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.ai-error-body {
    display: flex;
    align-items: flex-start;
    gap: 6px;
    line-height: 1.4;
}

.ai-retry-btn {
    background-color: #8a1c13;
    color: #ffffff;
    border: none;
    border-radius: 22px;
    padding: 8px 14px;
    min-height: 44px;
    min-width: 44px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    flex-shrink: 0;
    transition: background-color 0.2s ease;
}

.ai-retry-btn:hover {
    background-color: #6d150e;
}

.ai-input-area {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px;
    background-color: #ffffff;
    border-top: 1px solid #f3d5df;
}

.sr-only-label {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

.ai-input {
    flex: 1;
    min-width: 0;
    padding: 10px 12px;
    min-height: 44px;
    border: 1px solid #b57b91;
    border-radius: 12px;
    font-family: inherit;
    font-size: 16px;
    color: #4a3038;
    background-color: #ffffff;
}

.ai-input::placeholder {
    color: #6b3f4c;
}

.ai-send-btn {
    padding: 10px 18px;
    min-height: 44px;
    min-width: 44px;
    border: none;
    border-radius: 22px;
    background-color: #a83f68;
    color: #ffffff;
    font-family: inherit;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    flex-shrink: 0;
    transition: background-color 0.2s ease;
}

.ai-send-btn:hover:not(:disabled) {
    background-color: #8f3257;
}

.ai-send-btn:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

@media (max-width: 480px) {
    .ai-widget {
        right: max(12px, env(safe-area-inset-right, 0px));
        bottom: max(12px, env(safe-area-inset-bottom, 0px));
    }

    .ai-panel {
        left: 12px;
        right: 12px;
        bottom: calc(78px + env(safe-area-inset-bottom, 0px));
        width: auto;
        max-width: none;
        height: min(75vh, 490px);
        max-height: calc(100vh - 96px);
    }
}

@supports (height: 100dvh) {
    .ai-panel {
        max-height: calc(100dvh - 120px);
    }

    @media (max-width: 480px) {
        .ai-panel {
            height: min(75dvh, 490px);
            max-height: calc(100dvh - 96px - env(safe-area-inset-bottom, 0px));
        }
    }
}

@media (prefers-reduced-motion: reduce) {
    .ai-launcher,
    .ai-header-btn,
    .ai-chip,
    .ai-retry-btn,
    .ai-send-btn {
        transition-duration: 0.001ms !important;
    }

    .ai-launcher:hover {
        transform: none !important;
    }
}

@media (forced-colors: active) {
    .ai-panel,
    .ai-bubble,
    .ai-chip,
    .ai-input,
    .ai-launcher,
    .ai-send-btn,
    .ai-header-btn {
        border: 1px solid ButtonText;
    }
}
</style>

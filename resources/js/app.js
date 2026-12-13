import { createApp } from 'vue';
import MenuAssistant from './components/MenuAssistant.vue';

const menuAssistantRoot = document.getElementById('menu-assistant');

if (menuAssistantRoot) {
    createApp(MenuAssistant).mount(menuAssistantRoot);
}

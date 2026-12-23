<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';

const props = defineProps({
    modalValue: Boolean
});
const emit = defineEmits(['update:modalValue']);

const modalRef = ref(null);
let modalInstance = null;

const initModal = () => {
    if (modalRef.value && window.bootstrap?.Modal && !modalInstance) {
        modalInstance = new window.bootstrap.Modal(modalRef.value, {
            backdrop: 'static',
            keyboard: true
        });

        modalRef.value.addEventListener('hidden.bs.modal', () => {
            emit('update:modalValue', false);
        });
    }
};

watch(() => props.modalValue, (newValue) => {
    if (!modalInstance) initModal();

    if (modalInstance) {
        if (newValue) {
            modalInstance.show();
        } else {
            // এরর বাচানোর জন্য চেক করা হচ্ছে এলিমেন্টটি DOM-এ আছে কিনা
            if (modalRef.value && document.body.contains(modalRef.value)) {
                modalInstance.hide();
            }
        }
    }
});

onMounted(() => {
    initModal();
    if (props.modalValue) {
        modalInstance?.show();
    }
});

onUnmounted(() => {
    if (modalInstance) {
        try {
            modalInstance.hide();
            modalInstance.dispose();
        } catch (e) {
            console.log('Modal already destroyed safely');
        }
    }
});
</script>

<template>
    <Teleport to="body">
        <div ref="modalRef" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
            <slot></slot>
        </div>
    </Teleport>
</template>

<style scoped>

    @media (min-width: 1200px) {
        .modal {
            /* top: 52px; */
            left: 50px;
        }
    }
</style>

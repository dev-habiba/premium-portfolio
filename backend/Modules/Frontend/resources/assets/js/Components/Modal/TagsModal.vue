
<script setup>
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    tag: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close']);

const form = useForm({
    name: '',
    slug: '',
});

watch(
    () => props.tag,
    (tag) => {
        form.clearErrors();

        if (tag) {
            form.defaults({
                name: tag.name ?? '',
                slug: tag.slug ?? '',
            });

            form.reset();
        } else {
            form.defaults({
                name: '',
                slug: '',
            });

            form.reset();
        }
    },
    { immediate: true }
);

// Close Modal
const closeModal = () => {
    form.reset();
    form.clearErrors();
    emit('close');
};

// Submit Form
const submit = () => {
    if (props.tag?.id) {
        form.put(route('tags.update', props.tag.id), {
            preserveScroll: true,

            onSuccess: () => {
                toast.success('Tag updated successfully!');
                closeModal();
            },

            onError: () => {
                toast.error('Failed to update tag.');
            },
        });
    } else {
        form.post(route('tags.store'), {
            preserveScroll: true,

            onSuccess: () => {
                toast.success('Tag created successfully!');
                closeModal();
            },

            onError: () => {
                toast.error('Failed to create tag.');
            },
        });
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submit">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i class="fa-solid fa-tags"></i>
                        {{ tag ? 'Update Tag' : 'Create Tag' }}
                    </h4>

                    <button
                        type="button"
                        class="btn-close"
                        @click="closeModal"
                    ></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body tag_modal_body">

                    <div class="row g-3">

                        <!-- Tag Name -->
                        <div class="col-md-12">
                            <label class="form-label">
                                Tag Name <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.name"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="Enter tag name"
                            />

                            <div
                                v-if="form.errors.name"
                                class="text-danger small"
                            >
                                {{ form.errors.name }}
                            </div>
                        </div>

                        <!-- Slug -->
                        <div class="col-md-12">
                            <label class="form-label">
                                Slug
                            </label>

                            <input
                                v-model="form.slug"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="Leave empty to generate automatically"
                            />

                            <div
                                v-if="form.errors.slug"
                                class="text-danger small"
                            >
                                {{ form.errors.slug }}
                            </div>

                            <small class="text-muted">
                                Example: laravel, vue-js, web-development
                            </small>
                        </div>

                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer me-1">

                    <button
                        type="button"
                        class="btn btn-danger btn-sm bg-gradient customs_btn"
                        @click="closeModal"
                    >
                        <i class="fa-solid fa-xmark"></i>
                        &nbsp;Close
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary btn-sm bg-gradient customs_btn"
                        :disabled="form.processing"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        &nbsp;{{ form.processing ? 'Processing...' : 'Save' }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.tag_modal_body {
    padding: 20px;
}
</style>


<script setup>
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    page: {
        type: Object,
        default: null,
    },
    nextSortOrder: {
        type: Number,
        default: 1,
    },
});

const emit = defineEmits(['close']);

const form = useForm({
    title: '',
    slug: '',
    template: 'default',
    content: '',
    meta_title: '',
    meta_description: '',
    status: 'draft',
    sort_order: 0,
    published_at: null,
    page_sections: [],
});

const createEmptySection = (sortOrder = 1) => ({
    id: null,
    section_key: '',
    title: '',
    content: {},
    settings: {},
    is_active: true,
    sort_order: sortOrder,
});

watch(
    () => [props.page, props.nextSortOrder],
    ([page, nextSortOrder]) => {
        form.clearErrors();

        if (page) {
            form.defaults({
                title: page.title ?? '',
                slug: page.slug ?? '',
                template: page.template ?? 'default',
                content: page.content ?? '',
                meta_title: page.meta_title ?? '',
                meta_description: page.meta_description ?? '',
                status: page.status ?? 'draft',
                sort_order: page.sort_order ?? 0,
                published_at: page.published_at
                    ? page.published_at.substring(0, 16)
                    : null,
                page_sections: (page.sections ?? []).map(section => ({
                    id: section.id ?? null,
                    section_key: section.section_key ?? '',
                    title: section.title ?? '',
                    content: section.content ?? {},
                    settings: section.settings ?? {},
                    is_active: Boolean(section.is_active),
                    sort_order: section.sort_order ?? 0,
                })),
            });
        } else {
            form.defaults({
                title: '',
                slug: '',
                template: 'default',
                content: '',
                meta_title: '',
                meta_description: '',
                status: 'draft',
                sort_order: nextSortOrder,
                published_at: null,
                page_sections: [],
            });
        }

        form.reset();
    },
    { immediate: true }
);

const addSection = () => {
    form.page_sections.push(
        createEmptySection(form.page_sections.length + 1)
    );
};

const removeSection = (index) => {
    form.page_sections.splice(index, 1);

    form.page_sections.forEach((section, i) => {
        section.sort_order = i + 1;
    });
};

const closeModal = () => {
    form.reset();
    form.clearErrors();
    emit('close');
};

const submitPageForm = () => {
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.page
                    ? 'Page updated successfully!'
                    : 'Page created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.page
                    ? 'Failed to update page!'
                    : 'Failed to create page!'
            );
        },
    };

    if (props.page) {
        form.put(route('pages.update', props.page.id), options);
    } else {
        form.post(route('pages.store'), options);
    }
};
</script>

<template>
    <div class="modal-dialog modal-xl">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitPageForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i :class="props.page
                            ? 'fa-solid fa-pen'
                            : 'fa-solid fa-file-lines'"
                        ></i>

                        {{ props.page ? 'Edit Page' : 'Add New Page' }}
                    </h4>

                    <button
                        type="button"
                        class="btn-close"
                        @click="closeModal"
                        aria-label="Close"
                    ></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body page_modal_body">
                    <div class="row g-3">

                        <!-- Page Title -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Page Title <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.title"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. About Me"
                                maxlength="150"
                                required
                            >

                            <div v-if="form.errors.title" class="text-danger small">
                                {{ form.errors.title }}
                            </div>
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6">
                            <label class="form-label">Slug</label>

                            <input
                                v-model="form.slug"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. about-me"
                            >

                            <div v-if="form.errors.slug" class="text-danger small">
                                {{ form.errors.slug }}
                            </div>
                        </div>

                        <!-- Template -->
                        <div class="col-md-6">
                            <label class="form-label">Template</label>

                            <select
                                v-model="form.template"
                                class="form-select form-select-sm"
                            >
                                <option value="default">Default</option>
                                <option value="full-width">Full Width</option>
                                <option value="landing">Landing Page</option>
                            </select>

                            <div v-if="form.errors.template" class="text-danger small">
                                {{ form.errors.template }}
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label class="form-label">Status</label>

                            <select
                                v-model="form.status"
                                class="form-select form-select-sm"
                            >
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>

                            <div v-if="form.errors.status" class="text-danger small">
                                {{ form.errors.status }}
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="col-12">
                            <label class="form-label">Page Content</label>

                            <textarea
                                v-model="form.content"
                                class="form-control form-control-sm"
                                rows="4"
                                placeholder="Write page content..."
                            ></textarea>

                            <div v-if="form.errors.content" class="text-danger small">
                                {{ form.errors.content }}
                            </div>
                        </div>

                        <!-- SEO Title -->
                        <div class="col-md-6">
                            <label class="form-label">Meta Title</label>

                            <input
                                v-model="form.meta_title"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="SEO title"
                            >

                            <div v-if="form.errors.meta_title" class="text-danger small">
                                {{ form.errors.meta_title }}
                            </div>
                        </div>

                        <!-- SEO Description -->
                        <div class="col-md-6">
                            <label class="form-label">Meta Description</label>

                            <textarea
                                v-model="form.meta_description"
                                class="form-control form-control-sm"
                                rows="2"
                                placeholder="SEO description"
                            ></textarea>

                            <div v-if="form.errors.meta_description" class="text-danger small">
                                {{ form.errors.meta_description }}
                            </div>
                        </div>

                        <!-- Sort Order -->
                        <div class="col-md-6">
                            <label class="form-label">Sort Order</label>

                            <input
                                v-model.number="form.sort_order"
                                type="number"
                                min="0"
                                class="form-control form-control-sm"
                            >

                            <div v-if="form.errors.sort_order" class="text-danger small">
                                {{ form.errors.sort_order }}
                            </div>
                        </div>

                        <!-- Published At -->
                        <div class="col-md-6">
                            <label class="form-label">Published At</label>

                            <input
                                v-model="form.published_at"
                                type="datetime-local"
                                class="form-control form-control-sm"
                            >

                            <div v-if="form.errors.published_at" class="text-danger small">
                                {{ form.errors.published_at }}
                            </div>
                        </div>

                        <!-- Page Sections -->
                        <div class="col-12 mt-4">
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-layer-group"></i>
                                    Page Sections
                                </h5>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary bg-gradient customs_btn"
                                    @click="addSection"
                                >
                                    <i class="fa-solid fa-plus"></i>
                                    &nbsp;Add Section
                                </button>
                            </div>

                            <div
                                v-if="form.page_sections.length === 0"
                                class="text-center text-muted border rounded p-3"
                            >
                                No sections added yet.
                            </div>

                            <div
                                v-for="(section, index) in form.page_sections"
                                :key="section.id ?? `new-${index}`"
                                class="border rounded p-3 mb-3"
                            >
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0">
                                        Section {{ index + 1 }}
                                    </h6>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-danger"
                                        @click="removeSection(index)"
                                    >
                                        <i class="fa-solid fa-trash"></i>
                                        Remove
                                    </button>
                                </div>

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Section Key
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            v-model="section.section_key"
                                            type="text"
                                            class="form-control form-control-sm"
                                            placeholder="e.g. hero"
                                            required
                                        >

                                        <div
                                            v-if="form.errors[`page_sections.${index}.section_key`]"
                                            class="text-danger small"
                                        >
                                            {{ form.errors[`page_sections.${index}.section_key`] }}
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Section Title</label>

                                        <input
                                            v-model="section.title"
                                            type="text"
                                            class="form-control form-control-sm"
                                            placeholder="e.g. Hero Section"
                                        >

                                        <div
                                            v-if="form.errors[`page_sections.${index}.title`]"
                                            class="text-danger small"
                                        >
                                            {{ form.errors[`page_sections.${index}.title`] }}
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Content (JSON)</label>

                                        <textarea
                                            :value="JSON.stringify(section.content ?? {}, null, 2)"
                                            @change="event => {
                                                try {
                                                    section.content = JSON.parse(event.target.value);
                                                    form.clearErrors(`page_sections.${index}.content`);
                                                } catch {
                                                    form.setError(`page_sections.${index}.content`, 'Invalid JSON format.');
                                                }
                                            }"
                                            class="form-control form-control-sm"
                                            rows="4"
                                            placeholder='{"heading":"Welcome"}'
                                        ></textarea>

                                        <div
                                            v-if="form.errors[`page_sections.${index}.content`]"
                                            class="text-danger small"
                                        >
                                            {{ form.errors[`page_sections.${index}.content`] }}
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Settings (JSON)</label>

                                        <textarea
                                            :value="JSON.stringify(section.settings ?? {}, null, 2)"
                                            @change="event => {
                                                try {
                                                    section.settings = JSON.parse(event.target.value);
                                                    form.clearErrors(`page_sections.${index}.settings`);
                                                } catch {
                                                    form.setError(`page_sections.${index}.settings`, 'Invalid JSON format.');
                                                }
                                            }"
                                            class="form-control form-control-sm"
                                            rows="3"
                                            placeholder='{"background":"light"}'
                                        ></textarea>

                                        <div
                                            v-if="form.errors[`page_sections.${index}.settings`]"
                                            class="text-danger small"
                                        >
                                            {{ form.errors[`page_sections.${index}.settings`] }}
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Sort Order</label>

                                        <input
                                            v-model.number="section.sort_order"
                                            type="number"
                                            min="0"
                                            class="form-control form-control-sm"
                                        >
                                    </div>

                                    <div class="col-md-6 d-flex align-items-end">
                                        <div class="form-check form-switch mb-2">
                                            <input
                                                v-model="section.is_active"
                                                class="form-check-input"
                                                type="checkbox"
                                                :id="`section_active_${index}`"
                                            >

                                            <label
                                                class="form-check-label fw-medium"
                                                :for="`section_active_${index}`"
                                            >
                                                Is Active
                                            </label>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div
                                v-if="form.errors.page_sections"
                                class="text-danger small"
                            >
                                {{ form.errors.page_sections }}
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer me-1">
                    <button
                        type="button"
                        class="btn btn-danger btn-sm bg-gradient customs_btn"
                        @click="closeModal"
                        :disabled="form.processing"
                    >
                        <i class="fa-solid fa-xmark"></i>
                        &nbsp;Close
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary btn-sm bg-gradient customs_btn"
                        :disabled="form.processing"
                    >
                        <i :class="props.page
                            ? 'fa-regular fa-pen-to-square'
                            : 'fa-regular fa-floppy-disk'"
                        ></i>

                        &nbsp;

                        {{ form.processing
                            ? 'Processing...'
                            : props.page
                                ? 'Update Page'
                                : 'Save Page'
                        }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.page_modal_body {
    padding: 20px;
}
</style>

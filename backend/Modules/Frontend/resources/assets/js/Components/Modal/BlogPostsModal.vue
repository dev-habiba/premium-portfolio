
<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    blogPost: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        default: () => [],
    },
    tags: {
        type: Array,
        default: () => [],
    },
    media: {
        type: Array,
        default: () => [],
    },
    nextSortOrder: {
        type: Number,
        default: 1,
    },
});

const emit = defineEmits(['close']);

const form = useForm({
    category_id: '',
    thumbnail_id: '',
    title: '',
    slug: '',
    excerpt: '',
    content: '',
    meta_title: '',
    meta_description: '',
    status: 'draft',
    is_featured: false,
    sort_order: 1,
    published_at: '',
    tags: [],
});

const selectedMedia = computed(() => {
    return props.media.find(
        media => Number(media.id) === Number(form.thumbnail_id)
    ) || null;
});

const formatDateTime = (value) => {
    if (!value) return '';

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return '';
    }

    const localDate = new Date(
        date.getTime() - date.getTimezoneOffset() * 60000
    );

    return localDate.toISOString().slice(0, 16);
};

watch(
    () => [props.blogPost, props.nextSortOrder],
    ([post, nextSortOrder]) => {
        form.clearErrors();

        if (post) {
            form.defaults({
                category_id: post.category_id ?? '',
                thumbnail_id: post.thumbnail_id ?? '',
                title: post.title ?? '',
                slug: post.slug ?? '',
                excerpt: post.excerpt ?? '',
                content: post.content ?? '',
                meta_title: post.meta_title ?? '',
                meta_description: post.meta_description ?? '',
                status: post.status ?? 'draft',
                is_featured: Boolean(post.is_featured),
                sort_order: post.sort_order ?? 0,
                published_at: formatDateTime(post.published_at),
                tags: (post.tags || []).map(tag => Number(tag.id)),
            });
        } else {
            form.defaults({
                category_id: '',
                thumbnail_id: '',
                title: '',
                slug: '',
                excerpt: '',
                content: '',
                meta_title: '',
                meta_description: '',
                status: 'draft',
                is_featured: false,
                sort_order: nextSortOrder ?? 1,
                published_at: '',
                tags: [],
            });
        }

        form.reset();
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
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.blogPost
                    ? 'Blog post updated successfully!'
                    : 'Blog post created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.blogPost
                    ? 'Failed to update blog post.'
                    : 'Failed to create blog post.'
            );
        },
    };

    const payload = {
        ...form.data(),
        category_id: form.category_id || null,
        thumbnail_id: form.thumbnail_id || null,
        published_at: form.published_at || null,
        tags: form.tags || [],
    };

    if (props.blogPost) {
        form.transform(() => payload)
            .put(route('blog_posts.update', props.blogPost.id), options);
    } else {
        form.transform(() => payload)
            .post(route('blog_posts.store'), options);
    }
};
</script>

<template>
    <div class="modal-dialog modal-xl">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submit">

                <!-- HEADER -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i class="fa-solid fa-newspaper"></i>
                        {{ props.blogPost ? 'Update Blog Post' : 'Create Blog Post' }}
                    </h4>

                    <button
                        type="button"
                        class="btn-close"
                        @click="closeModal"
                    ></button>
                </div>

                <!-- BODY -->
                <div class="modal-body blog_post_modal_body">
                    <div class="row g-3">

                        <!-- Title -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Post Title <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.title"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="Enter post title"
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
                                placeholder="Leave empty to generate automatically"
                            >

                            <div v-if="form.errors.slug" class="text-danger small">
                                {{ form.errors.slug }}
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label class="form-label">Category</label>

                            <select
                                v-model="form.category_id"
                                class="form-select form-select-sm"
                            >
                                <option value="">Select Category</option>

                                <option
                                    v-for="category in props.categories"
                                    :key="category.id"
                                    :value="category.id"
                                >
                                    {{ category.name }}
                                </option>
                            </select>

                            <div v-if="form.errors.category_id" class="text-danger small">
                                {{ form.errors.category_id }}
                            </div>
                        </div>

                        <!-- Thumbnail -->
                        <div class="col-md-6">
                            <label class="form-label">Thumbnail</label>

                            <select
                                v-model="form.thumbnail_id"
                                class="form-select form-select-sm"
                            >
                                <option value="">Select Thumbnail</option>

                                <option
                                    v-for="item in props.media"
                                    :key="item.id"
                                    :value="item.id"
                                >
                                    {{ item.original_name }}
                                </option>
                            </select>

                            <div v-if="form.errors.thumbnail_id" class="text-danger small">
                                {{ form.errors.thumbnail_id }}
                            </div>

                            <div v-if="selectedMedia" class="mt-2">
                                <img
                                    :src="selectedMedia.url"
                                    alt="Selected thumbnail"
                                    class="thumbnail_preview"
                                >
                            </div>
                        </div>

                        <!-- Excerpt -->
                        <div class="col-12">
                            <label class="form-label">Excerpt</label>

                            <textarea
                                v-model="form.excerpt"
                                class="form-control form-control-sm"
                                rows="2"
                                maxlength="500"
                                placeholder="Write a short summary of the post"
                            ></textarea>

                            <div v-if="form.errors.excerpt" class="text-danger small">
                                {{ form.errors.excerpt }}
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="col-12">
                            <label class="form-label">
                                Content <span class="text-danger">*</span>
                            </label>

                            <textarea
                                v-model="form.content"
                                class="form-control form-control-sm"
                                rows="8"
                                placeholder="Write your blog post content"
                            ></textarea>

                            <div v-if="form.errors.content" class="text-danger small">
                                {{ form.errors.content }}
                            </div>
                        </div>

                        <!-- Tags -->
                        <div class="col-12">
                            <label class="form-label">Tags</label>

                            <select
                                v-model="form.tags"
                                class="form-select form-select-sm"
                                multiple
                                size="5"
                            >
                                <option
                                    v-for="tag in props.tags"
                                    :key="tag.id"
                                    :value="tag.id"
                                >
                                    {{ tag.name }}
                                </option>
                            </select>

                            <small class="text-muted">
                                Hold Ctrl (Windows) or Command (Mac) to select multiple tags.
                            </small>

                            <div v-if="form.errors.tags" class="text-danger small">
                                {{ form.errors.tags }}
                            </div>

                            <div
                                v-if="form.errors['tags.0']"
                                class="text-danger small"
                            >
                                {{ form.errors['tags.0'] }}
                            </div>
                        </div>

                        <!-- Meta Title -->
                        <div class="col-md-6">
                            <label class="form-label">Meta Title</label>

                            <input
                                v-model="form.meta_title"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="Enter SEO meta title"
                            >

                            <div v-if="form.errors.meta_title" class="text-danger small">
                                {{ form.errors.meta_title }}
                            </div>
                        </div>

                        <!-- Meta Description -->
                        <div class="col-md-6">
                            <label class="form-label">Meta Description</label>

                            <textarea
                                v-model="form.meta_description"
                                class="form-control form-control-sm"
                                rows="2"
                                placeholder="Enter SEO meta description"
                            ></textarea>

                            <div v-if="form.errors.meta_description" class="text-danger small">
                                {{ form.errors.meta_description }}
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-4">
                            <label class="form-label">
                                Status <span class="text-danger">*</span>
                            </label>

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

                        <!-- Sort Order -->
                        <div class="col-md-4">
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
                        <div class="col-md-4">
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

                        <!-- Featured -->
                        <div class="col-12">
                            <div class="form-check">
                                <input
                                    id="blogPostFeatured"
                                    v-model="form.is_featured"
                                    type="checkbox"
                                    class="form-check-input"
                                >

                                <label
                                    for="blogPostFeatured"
                                    class="form-check-label"
                                >
                                    Featured Post
                                </label>
                            </div>

                            <div v-if="form.errors.is_featured" class="text-danger small">
                                {{ form.errors.is_featured }}
                            </div>
                        </div>

                    </div>
                </div>

                <!-- FOOTER -->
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
                        <i class="fa-solid fa-floppy-disk"></i>
                        &nbsp;{{ form.processing ? 'Processing...' : 'Save' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.blog_post_modal_body {
    padding: 20px;
}

.thumbnail_preview {
    width: 140px;
    height: 90px;
    object-fit: cover;
    border: 1px solid #ddd;
    border-radius: 5px;
}
</style>

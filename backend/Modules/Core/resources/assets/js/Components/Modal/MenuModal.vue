
<script setup>
import { watch, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    menu: {
        type: Object,
        default: null,
    },
    parentMenus: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['close']);

// Get next display order
const nextOrder = computed(() => {
    const orders = props.parentMenus
        .map(menu => Number(menu.sort_order))
        .filter(order => Number.isFinite(order));

    return orders.length
        ? Math.max(...orders) + 1
        : 1;
});

// Form
const form = useForm({
    title: '',
    icon: '',
    url: '',
    route: '',
    params: '',
    parent_id: null,
    sort_order: 1,
    permission: '',
    roles: [],
    module: '',
    target: '_self',
    is_active: true,
    is_hidden: false,
});

// Close Modal
const closeModal = () => {
    form.reset();
    form.clearErrors();
    emit('close');
};

// Watch Menu for Edit/Create
watch(
    () => props.menu,
    (menu) => {
        if (menu) {
            form.title = menu.title ?? '';
            form.icon = menu.icon ?? '';
            form.url = menu.url ?? '';
            form.route = menu.route ?? '';

            form.params = menu.params
                ? JSON.stringify(menu.params)
                : '';

            form.parent_id = menu.parent_id ?? null;
            form.sort_order = menu.sort_order ?? 1;
            form.permission = menu.permission ?? '';
            form.roles = menu.roles ?? [];
            form.module = menu.module ?? '';
            form.target = menu.target ?? '_self';
            form.is_active = Boolean(menu.is_active);
            form.is_hidden = Boolean(menu.is_hidden);
        } else {
            form.reset();
            form.parent_id = null;
            form.sort_order = nextOrder.value;
        }

        form.clearErrors();
    },
    { immediate: true }
);

// Submit Form
const submitMenuForm = () => {
    let params = null;

    if (form.params.trim() !== '') {
        try {
            params = JSON.parse(form.params);
        } catch {
            toast.error('Invalid JSON parameters!');
            return;
        }

        if (
            params === null ||
            typeof params !== 'object'
        ) {
            toast.error('Parameters must be a JSON object or array!');
            return;
        }
    }

    const submitOptions = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.menu
                    ? 'Menu updated successfully!'
                    : 'Menu created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.menu
                    ? 'Failed to update menu!'
                    : 'Failed to create menu!'
            );
        },
    };

    form.transform(data => ({
        ...data,
        params,
        parent_id: data.parent_id || null,
        sort_order: Number(data.sort_order),
    }));

    if (props.menu) {
        form.put(
            route('menus.update', props.menu.id),
            submitOptions
        );
    } else {
        form.post(
            route('menus.store'),
            submitOptions
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitMenuForm">

                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i :class="props.menu
                            ? 'fa-solid fa-pen'
                            : 'fa-solid fa-bars'">
                        </i>

                        {{ props.menu ? 'Edit Menu' : 'Add New Menu' }}
                    </h4>

                    <button
                        type="button"
                        class="btn-close"
                        @click="closeModal"
                        aria-label="Close"
                    ></button>
                </div>

                <div class="modal-body menu_modal_body">
                    <div class="row g-3">

                        <!-- Menu Title -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Menu Title
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.title"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Dashboard"
                                required
                            >

                            <div v-if="form.errors.title" class="text-danger small">
                                {{ form.errors.title }}
                            </div>
                        </div>

                        <!-- Menu Icon -->
                        <div class="col-md-6">
                            <label class="form-label">Menu Icon</label>

                            <input
                                v-model="form.icon"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. fa-solid fa-house"
                            >

                            <div v-if="form.errors.icon" class="text-danger small">
                                {{ form.errors.icon }}
                            </div>
                        </div>

                        <!-- Direct URL -->
                        <div class="col-md-6">
                            <label class="form-label">Direct URL Path</label>

                            <input
                                v-model="form.url"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. /admin/dashboard"
                            >

                            <div v-if="form.errors.url" class="text-danger small">
                                {{ form.errors.url }}
                            </div>
                        </div>

                        <!-- Laravel Route -->
                        <div class="col-md-6">
                            <label class="form-label">Laravel Route Name</label>

                            <input
                                v-model="form.route"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. admin.dashboard"
                            >

                            <div v-if="form.errors.route" class="text-danger small">
                                {{ form.errors.route }}
                            </div>
                        </div>

                        <!-- Route Parameters -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Route Parameters (JSON)
                            </label>

                            <input
                                v-model="form.params"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder='e.g. {"id": 1}'
                            >

                            <div v-if="form.errors.params" class="text-danger small">
                                {{ form.errors.params }}
                            </div>
                        </div>

                        <!-- Parent Menu -->
                        <div class="col-md-6">
                            <label class="form-label">Parent Menu</label>

                            <select
                                v-model="form.parent_id"
                                class="form-select form-select-sm"
                            >
                                <option :value="null">
                                    None (Root Menu)
                                </option>

                                <option
                                    v-for="parent in parentMenus"
                                    :key="parent.id"
                                    :value="parent.id"
                                    :disabled="props.menu?.id === parent.id"
                                >
                                    {{ parent.title }}
                                </option>
                            </select>

                            <div v-if="form.errors.parent_id" class="text-danger small">
                                {{ form.errors.parent_id }}
                            </div>
                        </div>

                        <!-- Display Order -->
                        <div class="col-md-6">
                            <label class="form-label">Display Order</label>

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

                        <!-- Link Target -->
                        <div class="col-md-6">
                            <label class="form-label">Link Target</label>

                            <select
                                v-model="form.target"
                                class="form-select form-select-sm"
                            >
                                <option value="_self">
                                    Same Window (_self)
                                </option>

                                <option value="_blank">
                                    New Tab (_blank)
                                </option>
                            </select>

                            <div v-if="form.errors.target" class="text-danger small">
                                {{ form.errors.target }}
                            </div>
                        </div>

                        <!-- Permission -->
                        <div class="col-md-6">
                            <label class="form-label">Permission</label>

                            <input
                                v-model="form.permission"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. users.view"
                            >
                        </div>

                        <!-- Module -->
                        <div class="col-md-6">
                            <label class="form-label">Module</label>

                            <input
                                v-model="form.module"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Core"
                            >
                        </div>

                        <!-- Roles -->
                        <div class="col-md-6">
                            <label class="form-label">Roles (JSON Array)</label>

                            <input
                                :value="JSON.stringify(form.roles)"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder='e.g. ["admin", "editor"]'
                                @change="event => {
                                    try {
                                        form.roles = JSON.parse(event.target.value);
                                    } catch {
                                        toast.error('Invalid roles JSON!');
                                    }
                                }"
                            >
                        </div>

                        <!-- Status -->
                        <div class="col-12 mt-3">
                            <div class="d-flex flex-wrap gap-4 p-2 bg-light rounded border">

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_active"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="is_active"
                                    >

                                    <label class="form-check-label fw-medium" for="is_active">
                                        Is Active
                                    </label>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_hidden"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="is_hidden"
                                    >

                                    <label class="form-check-label fw-medium" for="is_hidden">
                                        Hide from Nav
                                    </label>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer -->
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
                        <i :class="props.menu
                            ? 'fa-regular fa-pen-to-square'
                            : 'fa-regular fa-floppy-disk'">
                        </i>

                        &nbsp;{{ props.menu ? 'Update Menu' : 'Save Menu' }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.menu_modal_body {
    padding: 20px;
}
</style>

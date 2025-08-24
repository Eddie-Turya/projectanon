@extends('layouts.app')
@section('title', 'My Projects - ProjectAnon')
@section('content')

<div x-data="projectManager()" class="space-y-6 animate-fade-in">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">My Projects</h1>
            <p class="text-gray-600 dark:text-gray-400">Manage and track all your projects in one place</p>
        </div>
        <div class="mt-4 lg:mt-0 flex items-center space-x-4">
            <button @click="toggleKanban()" 
                    class="flex items-center px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition-all duration-200">
                <i class="fas fa-columns mr-2"></i>
                <span x-text="showKanban ? 'Hide Kanban' : 'Show Kanban'"></span>
            </button>
            <a href="{{ route('projects.create') }}" 
               class="flex items-center px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-plus mr-2"></i>
                New Project
            </a>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-gray-700">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" 
                           x-model="searchQuery"
                           @input="debounceSearch()"
                           placeholder="Search projects..." 
                           class="w-full pl-10 pr-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                </div>
            </div>
            
            <!-- Status Filter -->
            <div>
                <select x-model="statusFilter" 
                        @change="filterProjects()"
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="">All Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
            
            <!-- Sort -->
            <div>
                <select x-model="sortBy" 
                        @change="sortProjects()"
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="created_at">Date Created</option>
                    <option value="title">Title</option>
                    <option value="status">Status</option>
                    <option value="updated_at">Last Updated</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Projects Table -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Projects List</h2>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        <span x-text="filteredProjects.length"></span> projects found
                    </span>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Project</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Created</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Updated</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    <template x-for="project in filteredProjects" :key="project.id">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-lg flex items-center justify-center"
                                             :class="{
                                                 'bg-yellow-100 dark:bg-yellow-900/30': project.status === 'Pending',
                                                 'bg-purple-100 dark:bg-purple-900/30': project.status === 'In Progress',
                                                 'bg-green-100 dark:bg-green-900/30': project.status === 'Completed'
                                             }">
                                            <i class="fas fa-fw"
                                               :class="{
                                                   'fa-clock text-yellow-600 dark:text-yellow-400': project.status === 'Pending',
                                                   'fa-spinner text-purple-600 dark:text-purple-400': project.status === 'In Progress',
                                                   'fa-check-circle text-green-600 dark:text-green-400': project.status === 'Completed'
                                               }"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white" x-text="project.title"></div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400" x-text="project.description ? project.description.substring(0, 60) + (project.description.length > 60 ? '...' : '') : 'No description'"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="relative" x-data="{ showStatusMenu: false }">
                                    <button @click="showStatusMenu = !showStatusMenu"
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium cursor-pointer hover:shadow-md transition-all duration-200"
                                            :class="{
                                                'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300': project.status === 'Pending',
                                                'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300': project.status === 'In Progress',
                                                'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300': project.status === 'Completed'
                                            }">
                                        <span x-text="project.status"></span>
                                        <i class="fas fa-chevron-down ml-1 text-xs"></i>
                                    </button>
                                    
                                    <div x-show="showStatusMenu" 
                                         @click.away="showStatusMenu = false"
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         class="absolute z-10 mt-1 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 py-1">
                                        <button @click="updateStatus(project.id, 'Pending'); showStatusMenu = false"
                                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                                            <i class="fas fa-clock text-yellow-500 mr-2"></i>
                                            Pending
                                        </button>
                                        <button @click="updateStatus(project.id, 'In Progress'); showStatusMenu = false"
                                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                                            <i class="fas fa-spinner text-purple-500 mr-2"></i>
                                            In Progress
                                        </button>
                                        <button @click="updateStatus(project.id, 'Completed'); showStatusMenu = false"
                                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                            Completed
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="formatDate(project.created_at)"></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="formatDate(project.updated_at)"></td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <button @click="editProject(project)"
                                            class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 p-2 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-all duration-200">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button @click="confirmDelete(project.id, project.title)"
                                            class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all duration-200">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            
            <!-- Empty State -->
            <div x-show="filteredProjects.length === 0" class="text-center py-12">
                <i class="fas fa-search text-4xl text-gray-300 dark:text-gray-600 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No projects found</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-4">Try adjusting your search or filters</p>
                <button @click="clearFilters()" 
                        class="text-blue-600 hover:text-blue-700 font-medium">Clear filters</button>
            </div>
        </div>
    </div>

    <!-- Kanban Board -->
    <div x-show="showKanban" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100"
         class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 p-6">
        
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Kanban Board</h2>
            <button @click="toggleKanban()" 
                    class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="kanban-board">
            <template x-for="status in ['Pending', 'In Progress', 'Completed']" :key="status">
                <div class="min-h-[400px]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-900 dark:text-white flex items-center">
                            <i class="fas fa-fw mr-2"
                               :class="{
                                   'fa-clock text-yellow-500': status === 'Pending',
                                   'fa-spinner text-purple-500': status === 'In Progress',
                                   'fa-check-circle text-green-500': status === 'Completed'
                               }"></i>
                            <span x-text="status"></span>
                        </h3>
                        <span class="px-2 py-1 text-xs rounded-full"
                              :class="{
                                  'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300': status === 'Pending',
                                  'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300': status === 'In Progress',
                                  'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300': status === 'Completed'
                              }"
                              x-text="getProjectsByStatus(status).length"></span>
                    </div>
                    
                    <div class="space-y-3 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl min-h-[350px]"
                         @drop="handleDrop($event, status)"
                         @dragover.prevent
                         @dragenter.prevent>
                        <template x-for="project in getProjectsByStatus(status)" :key="project.id">
                            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 cursor-move hover:shadow-md transition-all duration-200 transform hover:-translate-y-1"
                                 :draggable="true"
                                 @dragstart="handleDragStart($event, project)"
                                 @dragend="handleDragEnd($event)">
                                <h4 class="font-medium text-gray-900 dark:text-white mb-2" x-text="project.title"></h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3" x-text="project.description ? (project.description.length > 80 ? project.description.substring(0, 80) + '...' : project.description) : 'No description'"></p>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-gray-500 dark:text-gray-400" x-text="formatDate(project.created_at)"></span>
                                    <div class="flex items-center space-x-1">
                                        <button @click="editProject(project)"
                                                class="text-blue-600 hover:text-blue-700 p-1 rounded hover:bg-blue-50 dark:hover:bg-blue-900/20">
                                            <i class="fas fa-edit text-xs"></i>
                                        </button>
                                        <button @click="confirmDelete(project.id, project.title)"
                                                class="text-red-600 hover:text-red-700 p-1 rounded hover:bg-red-50 dark:hover:bg-red-900/20">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Edit Project Modal -->
    <div x-show="showEditModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="closeEditModal()"></div>
            
            <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-gray-800 shadow-xl rounded-2xl">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Edit Project</h3>
                    <button @click="closeEditModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form @submit.prevent="updateProject()" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title</label>
                        <input type="text" 
                               x-model="editForm.title"
                               required
                               class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                        <textarea x-model="editForm.description"
                                  rows="3"
                                  class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select x-model="editForm.status"
                                class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                    
                    <div class="flex items-center justify-end space-x-3 pt-4">
                        <button type="button" 
                                @click="closeEditModal()"
                                class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                                :disabled="editForm.loading"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 transition-all duration-200">
                            <span x-show="!editForm.loading">Update</span>
                            <span x-show="editForm.loading" class="flex items-center">
                                <i class="fas fa-spinner fa-spin mr-2"></i>
                                Updating...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="closeDeleteModal()"></div>
            
            <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-gray-800 shadow-xl rounded-2xl">
                <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-red-100 dark:bg-red-900/30 rounded-full">
                    <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-xl"></i>
                </div>
                
                <div class="text-center">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Delete Project</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">
                        Are you sure you want to delete "<span x-text="deleteForm.projectTitle" class="font-medium"></span>"? This action cannot be undone.
                    </p>
                    
                    <div class="flex items-center justify-center space-x-3">
                        <button @click="closeDeleteModal()"
                                class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                            Cancel
                        </button>
                        <button @click="deleteProject()"
                                :disabled="deleteForm.loading"
                                class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50 transition-all duration-200">
                            <span x-show="!deleteForm.loading">Delete</span>
                            <span x-show="deleteForm.loading" class="flex items-center">
                                <i class="fas fa-spinner fa-spin mr-2"></i>
                                Deleting...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function projectManager() {
    return {
        projects: @json($projects->toArray()),
        filteredProjects: [],
        searchQuery: '',
        statusFilter: '',
        sortBy: 'created_at',
        showKanban: false,
        showEditModal: false,
        showDeleteModal: false,
        searchTimeout: null,
        draggedProject: null,
        
        editForm: {
            id: null,
            title: '',
            description: '',
            status: 'Pending',
            loading: false
        },
        
        deleteForm: {
            id: null,
            projectTitle: '',
            loading: false
        },

        init() {
            this.filteredProjects = [...this.projects];
            this.sortProjects();
        },

        debounceSearch() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.filterProjects();
            }, 300);
        },

        filterProjects() {
            let filtered = [...this.projects];
            
            // Search filter
            if (this.searchQuery) {
                filtered = filtered.filter(project => 
                    project.title.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    (project.description && project.description.toLowerCase().includes(this.searchQuery.toLowerCase()))
                );
            }
            
            // Status filter
            if (this.statusFilter) {
                filtered = filtered.filter(project => project.status === this.statusFilter);
            }
            
            this.filteredProjects = filtered;
            this.sortProjects();
        },

        sortProjects() {
            this.filteredProjects.sort((a, b) => {
                if (this.sortBy === 'title') {
                    return a.title.localeCompare(b.title);
                }
                if (this.sortBy === 'status') {
                    return a.status.localeCompare(b.status);
                }
                // Default to date sorting (created_at or updated_at)
                return new Date(b[this.sortBy]) - new Date(a[this.sortBy]);
            });
        },

        clearFilters() {
            this.searchQuery = '';
            this.statusFilter = '';
            this.sortBy = 'created_at';
            this.filterProjects();
        },

        toggleKanban() {
            this.showKanban = !this.showKanban;
        },

        getProjectsByStatus(status) {
            return this.filteredProjects.filter(project => project.status === status);
        },

        handleDragStart(event, project) {
            this.draggedProject = project;
            event.dataTransfer.effectAllowed = 'move';
            event.target.style.opacity = '0.5';
        },

        handleDragEnd(event) {
            event.target.style.opacity = '1';
            this.draggedProject = null;
        },

        async handleDrop(event, newStatus) {
            event.preventDefault();
            
            if (this.draggedProject && this.draggedProject.status !== newStatus) {
                await this.updateStatus(this.draggedProject.id, newStatus, false);
            }
        },

        async updateStatus(projectId, newStatus, showToast = true) {
            try {
                const response = await fetch(`/projects/${projectId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: newStatus })
                });

                if (response.ok) {
                    const data = await response.json();
                    
                    // Update local data
                    const projectIndex = this.projects.findIndex(p => p.id === projectId);
                    if (projectIndex !== -1) {
                        this.projects[projectIndex].status = newStatus;
                        this.projects[projectIndex].updated_at = new Date().toISOString();
                    }
                    
                    this.filterProjects();
                    
                    if (showToast) {
                        showToast(data.message || 'Project status updated successfully!', 'success');
                    }
                } else {
                    const errorData = await response.json();
                    showToast(errorData.message || 'Failed to update project status', 'error');
                }
            } catch (error) {
                console.error('Error updating project:', error);
                showToast('An error occurred while updating the project', 'error');
            }
        },

        editProject(project) {
            this.editForm = {
                id: project.id,
                title: project.title,
                description: project.description || '',
                status: project.status,
                loading: false
            };
            this.showEditModal = true;
        },

        async updateProject() {
            this.editForm.loading = true;
            
            try {
                const response = await fetch(`/projects/${this.editForm.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        title: this.editForm.title,
                        description: this.editForm.description,
                        status: this.editForm.status
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    
                    // Update local data
                    const projectIndex = this.projects.findIndex(p => p.id === this.editForm.id);
                    if (projectIndex !== -1) {
                        this.projects[projectIndex] = {
                            ...this.projects[projectIndex],
                            title: this.editForm.title,
                            description: this.editForm.description,
                            status: this.editForm.status,
                            updated_at: new Date().toISOString()
                        };
                    }
                    
                    this.filterProjects();
                    this.closeEditModal();
                    showToast(data.message || 'Project updated successfully!', 'success');
                } else {
                    const errorData = await response.json();
                    showToast(errorData.message || 'Failed to update project', 'error');
                }
            } catch (error) {
                console.error('Error updating project:', error);
                showToast('An error occurred while updating the project', 'error');
            } finally {
                this.editForm.loading = false;
            }
        },

        closeEditModal() {
            this.showEditModal = false;
            this.editForm = {
                id: null,
                title: '',
                description: '',
                status: 'Pending',
                loading: false
            };
        },

        confirmDelete(projectId, projectTitle) {
            this.deleteForm = {
                id: projectId,
                projectTitle: projectTitle,
                loading: false
            };
            this.showDeleteModal = true;
        },

        async deleteProject() {
            this.deleteForm.loading = true;
            
            try {
                const response = await fetch(`/projects/${this.deleteForm.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    
                    // Remove from local data
                    this.projects = this.projects.filter(p => p.id !== this.deleteForm.id);
                    this.filterProjects();
                    
                    this.closeDeleteModal();
                    showToast(data.message || 'Project deleted successfully!', 'success');
                } else {
                    const errorData = await response.json();
                    showToast(errorData.message || 'Failed to delete project', 'error');
                }
            } catch (error) {
                console.error('Error deleting project:', error);
                showToast('An error occurred while deleting the project', 'error');
            } finally {
                this.deleteForm.loading = false;
            }
        },

        closeDeleteModal() {
            this.showDeleteModal = false;
            this.deleteForm = {
                id: null,
                projectTitle: '',
                loading: false
            };
        },

        formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
    }
}
</script>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        showToast('{{ session('success') }}', 'success');
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        showToast('{{ session('error') }}', 'error');
    });
</script>
@endif

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @foreach($errors->all() as $error)
            showToast('{{ $error }}', 'error');
        @endforeach
    });
</script>
@endif

@endsection
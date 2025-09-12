@props([
    'title' => 'Delete Item',
    'text' => 'Are you sure you want to delete this item? This action cannot be undone.'
])

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 flex items-center justify-center hidden z-50">
    <!-- Background overlay -->
    <div class="absolute inset-0 bg-gray-500/25 pointer-events-none z-0"></div>

    <!-- Modal content -->
    <div class="relative z-10 p-5 border w-96 shadow-xl rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                    </path>
                </svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $title }}</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">{{ $text }}</p>
            </div>
            <div class="items-center px-4 py-3">
                <form id="delete-form" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button id="confirm-delete-button" type="submit"
                        class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md w-auto shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Delete
                    </button>
                    <button id="cancel-button" type="button"
                        class="px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md w-auto ml-2 shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                        Cancel
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Logic for delete confirmation modal
    const modal = document.getElementById('delete-modal');
    if (modal) {
        const deleteForm = document.getElementById('delete-form');
        const cancelButton = document.getElementById('cancel-button');
        const deleteButtons = document.querySelectorAll('.delete-button');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation(); // Stop row click event
                const url = this.dataset.url;
                deleteForm.action = url;
                modal.classList.remove('hidden');
            });
        });

        cancelButton.addEventListener('click', function() {
            modal.classList.add('hidden');
        });

        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                modal.classList.add('hidden');
            }
        });
    }
</script>
@endpush
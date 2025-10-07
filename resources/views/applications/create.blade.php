<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Submit Application
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <form id="application-form" class="m-auto sm:px-6 lg:p-8" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium mt-3 text-gray-700">Contact Email</label>
                        <input type="email" name="contact_email" required
                            class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mt-3 text-gray-700">Contact Phone</label>
                        <input type="text" name="contact_phone" placeholder="+1234567890" required
                            class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mt-3 text-gray-700">Date of Birth</label>
                        <input type="date" name="date_of_birth"
                            class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm mt-3 font-medium text-gray-700">Gender</label>
                        <select name="gender"
                            class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">—</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm mt-3 font-medium text-gray-700">Country</label>
                        <input type="text" name="country"
                            class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm mt-3 font-medium text-gray-700">Files (images & PDFs)</label>
                        <input type="file" id="files-input" name="files[]" multiple
                            class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <p class="text-xs text-gray-500 mt-1">You can upload multiple files (jpg, png, gif, pdf)</p>
                        <ul id="files-list" class="mt-2 text-sm text-gray-700"></ul>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mt-3 text-gray-700">Comments</label>
                        <textarea name="comments" rows="4"
                            class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                    </div>

                    <!-- عرض الرسائل -->
                    <div id="alert-box" class="mt-4 text-left hidden opacity-0 transition-opacity duration-500"></div>

                    <div class="flex justify-center mt-6">
                        <button type="submit" id="submit-btn"
                            class="p-4 bg-gray-100 text-gray-700 font-semibold rounded-md shadow hover:bg-indigo-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-150">
                            Save Application
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        console.log("Application form script loaded");

        const filesInput = document.getElementById('files-input');
        const filesList = document.getElementById('files-list');
        const alertBox = document.getElementById('alert-box');
        const submitBtn = document.getElementById('submit-btn');

        filesInput.addEventListener('change', () => {
            filesList.innerHTML = '';
            for (let i = 0; i < filesInput.files.length; i++) {
                const li = document.createElement('li');
                li.textContent = filesInput.files[i].name;
                filesList.appendChild(li);
            }
        });

        document.getElementById('application-form').addEventListener('submit', async function(e) {
            e.preventDefault();

            // تغيير الزر أثناء الإرسال
            submitBtn.textContent = 'Submitting...';
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-70', 'cursor-not-allowed');

            hideAlert();

            const form = e.target;
            const formData = new FormData(form);

            const files = filesInput.files;
            formData.delete('files[]');
            for (let i = 0; i < files.length; i++) {
                formData.append('files[]', files[i]);
            }

            try {
                const res = await fetch("{{ route('applications.store') }}", {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                    headers: {'X-Requested-With': 'XMLHttpRequest'}
                });

                const json = await res.json();
                console.log("Response:", json);

                if (res.ok) {
                    showAlert((json.message || 'Application submitted successfully!'), 'success');
                    form.reset();
                    filesList.innerHTML = '';
                } else {
                    let text = '';
                    if (json.errors) {
                        for (const k in json.errors) {
                            text += `<p>${json.errors[k].join('<br>')}</p>`;
                        }
                    } else if (json.message) {
                        text = json.message;
                    } else {
                        text = 'Unknown error';
                    }
                    showAlert( text, 'error');
                }
            } catch (err) {
                console.error("Fetch error:", err);
                showAlert('Network error: ' + err.message, 'error');
            } finally {
                submitBtn.textContent = 'Save Application';
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-70', 'cursor-not-allowed');
            }
        });

        //دالة عرض الرسالة مع أنيميشن
        function showAlert(message, type) {
            alertBox.innerHTML = message;
            alertBox.classList.remove('hidden');
            alertBox.className = 'mt-4 text-left p-3 rounded-md opacity-0 transition-opacity duration-500 ' +
                (type === 'success'
                    ? 'bg-green-100 text-green-700 border border-green-300'
                    : 'bg-red-100 text-red-700 border border-red-300');

            // fade in
            setTimeout(() => {
                alertBox.classList.add('opacity-100');
            }, 50);

            // fade out بعد 5 ثواني
            setTimeout(() => {
                alertBox.classList.remove('opacity-100');
                alertBox.classList.add('opacity-0');
                setTimeout(() => alertBox.classList.add('hidden'), 500);
            }, 5000);
        }

        // دالة لإخفاء الرسالة عند إرسال جديد
        function hideAlert() {
            alertBox.classList.remove('opacity-100');
            alertBox.classList.add('opacity-0');
            setTimeout(() => alertBox.classList.add('hidden'), 500);
        }
    </script>
    @endpush
</x-app-layout>

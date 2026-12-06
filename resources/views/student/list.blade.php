<x-layouts.app title="Students">
    <h1>Students</h1>
    <p><a href="{{ route('students.create') }}">Create Student</a></p>

    <section data-workshop-list="students" data-endpoint="{{ route('students.data') }}" data-columns="5">
        <p>
            <label for="student-search">Search students by name</label>
            <input id="student-search" data-search type="search" maxlength="255" autocomplete="off">
        </p>
        <p data-status role="status"></p>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                </tbody>
            </table>
        </div>

        <p data-pagination>
            <button type="button" data-previous disabled>Previous</button>
            <span data-page-label></span>
            <button type="button" data-next disabled>Next</button>
        </p>
        <noscript><p>Enable JavaScript to load the student list.</p></noscript>

        <template data-row>
            <tr>
                <td data-field="id"></td>
                <td data-field="name"></td>
                <td data-field="email"></td>
                <td data-field="phone"></td>
                <td class="actions">
                    <a href="{{ route('students.show', '__record__') }}">View</a>
                    <a href="{{ route('students.edit', '__record__') }}">Edit</a>
                    <x-delete-form :action="route('students.destroy', '__record__')" />
                </td>
            </tr>
        </template>
    </section>
    <script type="module" src="{{ asset('js/workshop5-lists.js') }}"></script>
</x-layouts.app>

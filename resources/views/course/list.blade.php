<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <p><a href="{{ route('courses.create') }}">Create Course</a></p>

    <section data-workshop-list="courses" data-endpoint="{{ route('courses.search') }}" data-columns="7">
        <p>
            <label for="course-search">Search courses by name</label>
            <input id="course-search" data-search type="search" maxlength="255" autocomplete="off">
        </p>
        <p data-status role="status"></p>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Duration</th>
                        <th scope="col">Fee</th>
                        <th scope="col">Difficulty</th>
                        <th scope="col">Active</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->duration }} weeks</td>
                            <td>{{ number_format($course->fee, 2) }}</td>
                            <td>{{ $course->difficulty }}</td>
                            <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="actions">
                                <a href="{{ route('courses.show', $course) }}">View</a>
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <template data-row>
            <tr>
                <td data-field="id"></td>
                <td data-field="name"></td>
                <td data-field="duration"></td>
                <td data-field="fee"></td>
                <td data-field="difficulty"></td>
                <td data-field="is_active"></td>
                <td class="actions">
                    <a href="{{ route('courses.show', '__record__') }}">View</a>
                    <a href="{{ route('courses.edit', '__record__') }}">Edit</a>
                    <x-delete-form :action="route('courses.destroy', '__record__')" />
                </td>
            </tr>
        </template>
    </section>
    <script type="module" src="{{ asset('js/workshop5-lists.js') }}"></script>
</x-layouts.app>

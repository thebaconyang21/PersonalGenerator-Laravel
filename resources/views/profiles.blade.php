<x-layout>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <div class="bg-white p-6 rounded-lg shadow-md h-fit">
            <h2 class="text-xl font-semibold mb-4">Add New Profile</h2>
            <form action="{{ route('profile.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <input type="text" name="name" placeholder="Full Name" class="w-full border p-2 rounded" required>
                    <div class="flex gap-2">

                        <div class="flex gap-2">
                            <input type="number" name="age" placeholder="Age" class="w-1/3 border p-2 rounded" required>
                            <select name="program" class="w-2/3 border p-2 rounded bg-white" required>
                                <option value="" disabled selected>Select Program</option>
                                <option value="BSIT">BS in Information Technology</option>
                                <option value="BSCS">BS in Computer Science</option>
                                <option value="BSIS">BS in Information Systems</option>
                                <option value="BSEMC">BS in Entertainment & Multimedia Computing</option>
                            </select>
                        </div>
                    </div>
                    <input type="email" name="email" placeholder="Email Address" class="w-full border p-2 rounded" required>
                    
                    <div>
                        <span class="text-sm text-gray-600 block mb-1">Gender</span>
                        <label class="mr-4"><input type="radio" name="gender" value="Male" required> Male</label>
                        <label><input type="radio" name="gender" value="Female"> Female</label>
                    </div>

                    <div>
                        <span class="text-sm text-gray-600 block mb-1">Hobbies (Pick 5)</span>
                        <div class="grid grid-cols-2 text-sm">
                            @foreach(['Reading Manwha', 'Playing Stardew Valley', 'Coding', 'Jigsaw Puzzles', 'Dreaming', 'Music', 'Stargazing', 'Photography'] as $hobby)
                                <label><input type="checkbox" name="hobbies[]" value="{{ $hobby }}"> {{ $hobby }}</label>
                            @endforeach
                        </div>
                    </div>

                    <textarea name="bio" placeholder="Short Biography" class="w-full border p-2 rounded h-24" required></textarea>
                    
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">Save Profile</button>
                </div>
            </form>
        </div>

        <div class="md:col-span-2">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Saved Profiles</h2>
                @if(count($profiles) > 0)
                    <form action="{{ route('profile.clear') }}" method="POST">
                        @csrf
                        <button class="bg-red-500 text-white px-4 py-2 rounded text-sm hover:bg-red-600">Clear All Profiles</button>
                    </form>
                @endif
            </div>

            <div class="space-y-6">
                @forelse($profiles as $profile)
                    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                        <div class="flex justify-between">
                            <h3 class="text-2xl font-bold text-gray-800">{{ $profile['name'] }}</h3>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm self-center">{{ $profile['program'] }}</span>
                        </div>
                        <p class="text-gray-500 mb-2 italic">{{ $profile['gender'] }}, {{ $profile['age'] }} years old</p>
                        <p class="text-blue-600 mb-4 underline text-sm">{{ $profile['email'] }}</p>
                        
                        <div class="mb-4">
                            <h4 class="font-bold text-gray-700">Hobbies:</h4>
                            <div class="flex flex-wrap gap-2 mt-1">
                                @foreach($profile['hobbies'] as $hobby)
                                    <span class="bg-gray-200 px-2 py-1 rounded text-xs">{{ $hobby }}</span>
                                @endforeach
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-bold text-gray-700">Biography:</h4>
                            <p class="text-gray-600 text-sm leading-relaxed">{{ $profile['bio'] }}</p>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-12 text-center rounded-lg shadow">
                        <p class="text-gray-400">No profiles generated yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>
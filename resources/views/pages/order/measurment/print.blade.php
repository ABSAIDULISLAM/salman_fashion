<html lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <title>Measurement Sheet</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 p-4">
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto">
            <div class="text-center mb-4">
                <h1 class="text-xl font-bold">Measurement Sheet</h1>
            </div>
            <div class="flex justify-between items-center mb-4">

                <div>
                    <p class="text-sm">প্রজেক্টের নাম:<span class="font-bold"> {{ $data->order->title ?? '-' }}</span></p>
                    <p class="text-sm">ডিজাইন নম্বর:<span class="font-bold"> {{ $data->order->design_number ?? '-' }}</span></p>
                    <p class="text-sm">ডিজাইনার নাম:<span class="font-bold"> {{ $data->order->designer_name ?? '-' }}</span></p>
                    <p class="text-sm">তারিখ:<span class="font-bold"> {{ $data->date }}</span></p>
                </div>

                <div>
                    <img  class="w-36 h-36 object-cover" src="{{ asset($data->order->image) }}"/>
                </div>
            </div>
            <div class="mb-4 text-center">
                <p class="text-sm">{{ $data->title }}</p>
            </div>
            <table class="w-full text-sm border-collapse border border-gray-300">
                <thead>
                    <tr>
                        <th class="border border-gray-300 p-2">সাইজ</th>
                        @php
                            $size_labels = json_decode($data->size_label, true) ?? []; // Example: ["১০\/১১","১২\/১৩","১৪\/১৫"]
                        @endphp
                        @foreach ($size_labels as $label)
                            <th class="border border-gray-300 p-2">{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        $size_names = json_decode($data->size_name, true) ?? []; // Example: ["S", "M", "L"]
                        $size_values = json_decode($data->size_value, true) ?? []; // Example: [["40","25","18"], ["42","26","19"], ["44","28","20"]]
                    @endphp
                    @foreach ($size_names as $key => $size)
                        <tr>
                            <td class="border border-gray-300 p-2">{{ $size }}</td>

                            @php
                                $extra_values = array_slice($size_values, $key * count($size_labels), count($size_labels));
                            @endphp

                            @foreach ($size_labels as $index => $label)
                                <td class="border border-gray-300 p-2">
                                    {!! $extra_values[$index] ?? 'N/A' !!}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-between items-center mt-4" style="margin-top: 50px">
                <div>
                    <p class="text-sm">Prepare by</p>
                    <p class="text-sm font-bold">{{ $data->user->name ?? '-' }}</p>
                </div>
                <div>
                    <hr>
                    <p class="text-sm">Approve by</p>
                </div>
            </div>
        </div>
    </body>
</html>

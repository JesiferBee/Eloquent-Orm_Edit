<x-app>
    <x-app>
        
        <form method="POST" action="{{ route('categories.update',$category->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="text" name="name" placeholder="Electronics, Furniture, etc" value="{{ $category->name }}">

            <button type="submit">Save</button>

        </form>
    </x-app>
    <style>
        form {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #f9fafb;
        }

        input,
        select,
        button {
            width: 100%;
            padding: 0.75rem;
            margin: 0.5rem 0;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            font-size: 1rem;
        }

        button {
            background: #3b82f6;
            color: white;
            cursor: pointer;
            border: none;
            margin-top: 1rem;
        }

        button:hover {
            background: #2563eb;
        }

        label {
            display: block;
            font-weight: 500;
            margin-top: 1rem;
            margin-bottom: 0.25rem;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.borderColor = '#3b82f6';
                    this.style.boxShadow = '0 0 0 3px rgba(59, 130, 246, 0.1)';
                });
                input.addEventListener('blur', function() {
                    this.style.borderColor = '#d1d5db';
                    this.style.boxShadow = 'none';
                });
            });
        });
    </script>

    <style>
        form {
            max-width: 600px;
            margin: 3rem auto;
            padding: 2.5rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        form h2 {
            text-align: center;
            color: #1f2937;
            margin-bottom: 2rem;
            font-size: 1.75rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #374151;
            font-size: 0.95rem;
        }

        input,
        select {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        input:hover,
        select:hover {
            border-color: #bfdbfe;
        }

        button {
            width: 100%;
            padding: 1rem;
            margin-top: 2rem;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        }

        button:active {
            transform: translateY(0);
        }
    </style>
</x-app>

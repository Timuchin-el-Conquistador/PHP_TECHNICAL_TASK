    <!DOCTYPE html>
    <html>
    <head>
        <title>Posts</title>
        <link rel="stylesheet" href="{{ asset('css/index.css') }}">
        <link rel="stylesheet" href="{{ asset('css/form.css') }}">
        <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    </head>
    <body>
        <div class='container'>
  <div class="form-container">
    <h2>Contact Us</h2>
<form id="contactForm" method="POST" action="{{ route('messages.store') }}">
    @csrf
      <div class="form-group">
        <label for="name">Full Name *</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name">
               @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

      </div>

      <div class="form-group">
        <label for="email">Email Address *</label>
        <input type="text" id="email" name="email" placeholder="Enter your email" class="@error('email') is-invalid @enderror">
            @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

      </div>

      <div class="form-group">
        <label for="message">Your Message *</label>
        <textarea id="message" name="message" placeholder="Enter your message (10-500 characters)" maxlength="500"></textarea>
        <div class="character-count"><span id="charCount">0</span>/500 characters</div>
           @error('message')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

      </div>

      <button type="submit" class="submit-btn" id="submitBtn">Send Message</button>
    </form>

@if(session('success'))
    <div class="success-message">{{ session('success') }}</div>
@endif

  </div>


  <div class="table-wrapper">
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Message</th>
          <th>Created</th>
        </tr>
      </thead>
      <tbody>
     @foreach($messages as $message)
        <tr>
          <td>{{ $message->name }}</td>
          <td>{{ $message->email }}</td> 
          <td>{{ $message->message }}</td>
          <td>{{ $message->created_at }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
</div>
    </body>
    </html>
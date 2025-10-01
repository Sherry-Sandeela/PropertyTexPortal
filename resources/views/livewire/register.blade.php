<x-layouts.app>
<div>
   
    <form wire:submit.prevent="register">
        <h2>Register Form</h2>
        <label for="">Name:</label><br>
        <input type="text" wire:model="name" placeholder="Name"><br>
        <label for="">Email:</label><br>
        <input type="email" wire:model="email" placeholder="Email"><br>
        <label for="">Password:</label><br>
        <input type="password" wire:model="password" placeholder="Password"><br>
        <label for="">Confirm Password:</label><br>
        <input type="password" wire:model="confirm_password" placeholder="Confirm Password"><br>

        <button type="submit">Register</button>

    </form>
    @if(@session()->has('success'))
    <p style="color: green">{{ session('success') }}</p>
      @endif  
    
</div>
</x-layouts.app>
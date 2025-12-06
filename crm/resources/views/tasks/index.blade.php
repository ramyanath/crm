<h1>Task Manager</h1>
<form method="POST" action="/add-task">
    @csrf
    <input type="text" name="task">
    <button>Add</button>
</form>

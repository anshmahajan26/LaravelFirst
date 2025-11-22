<div>
    <h2>Add new user</h2>
    <form action="/addUser" method="post">
        @csrf
        <div>
            <input type="text" placeholder="Enter user" name = "username">
        </div>
        <br>
        <br>
        <div>
            <input type="text" placeholder="City" name = "City">
        </div>
        <br>
        <br>
        <div>
            <input type="text" placeholder="email" name = "email">
        </div>
        <div>
          <button>Submit</button>
        </div>
    </form>
</div>
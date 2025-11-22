<h1>Form 2</h1>
<div>
    <form action="addUser2" method="post">
        @csrf
        <div>
            <h5>user skill</h5>
            <input type="checkbox" name= skill value="php"id="php">
            <label for="php">php</label>

             <input type="checkbox" name= skill value="node"id="node">
            <label for="node">node</label>

             <input type="checkbox" name= skill value="java"id="java">
            <label for="java">java</label>
        </div>
        <div>
            <h5>Gender</h5>
            <input type="radio" name = "gender" value="male" id= "male">
            <label for="male">Male</label>
            <input type="radio" name = "gender" value="female" id= "female">
            <label for="female">female</label>

        </div>
        <button>submit</button>
    </form>
</div>
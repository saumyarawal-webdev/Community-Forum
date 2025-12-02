!-- Alert Form (Partials/alert.html) -->
<div class="container" id="Que">
    <form id="alertForm"> <!-- Give the form an ID for easy access -->
        <div class="alert alert-success alert-dismissible fade show">
            <div class="mb-3">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <label for="exampleFormControlInput1" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" placeholder="question goes here">
            </div>
            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
                <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>
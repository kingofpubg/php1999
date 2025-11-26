<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create_categories</title>
    <?php include("html/style.php");?>
</head>
<body>
    <section>
        <div class="container-fluid">
            <div class="row">
                <?php include("html/aside.php");?>
                <main class="col">
                    
                    <h1>Category New</h1>
                    <form action="/save_category.php" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Nhập vào đây">
                        </div>
                       <div class="mb-3">
                            <label  class="form-label">Slug</label>
                            <input type="text" name="slug" class="form-control" placeholder="Nhập vào đây">
                       </div>

                        <div class="mb-3">
                            <label  class="form-label">Icon</label>
                            <input type="file" accept="image/*" name="icon" class="form-control" placeholder="Nhập vào đây">
                       </div>


                       <div class="mb-3">
                          <div class="form-check">
                             <input class="form-check-input" type="checkbox" id="disabledFieldsetCheck" disabled>
                             <label class="form-check-label" for="disabledFieldsetCheck">
         
                             </label>
                           </div>
                          </div>
                           <button type="submit" class="btn btn-primary">Submit</button>
                    

                </main>
               
            </div>
        </div>
    </section>

    


    
</body>
</html>
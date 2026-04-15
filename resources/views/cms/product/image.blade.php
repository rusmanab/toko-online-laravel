<div class="tab-pane" id="tab_images">
    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <td>Image</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="controls">
                            <div class="fileinput fileinput-<?php echo $img ? "exists":"new" ?>" data-provides="fileinput">
                                <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"> 
                                    <?php
                                    if ($img){
                                        echo '<img src="'.$img .'" alt="" />';
                                    }
                                    ?>
                                </div>
                                <div>
                                    <span class="btn default btn-file">
                                        <span class="fileinput-new"> Select image </span>
                                        <span class="fileinput-exists"> Change </span>
                                        <input type="file" name="userfile"> </span>
                                    <a href="javascript:;" class="btn default fileinput-exists" data-dismiss="fileinput"> Remove </a>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="alert alert-danger margin-bottom-10">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
        <i class="fa fa-warning fa-lg"></i> Image type .jpg,.png,.jpeg, Max 4Mb. 
    </div>

    <div id="tab_images_uploader_container" class="text-align-reverse margin-bottom-10">
        <a id="tab_images_uploader_pickfiles" href="javascript:;" class="btn btn-success" data-upload="<?php echo site_url('product/doupload')?>">
            <i class="fa fa-plus"></i> Select Files </a>
        <a id="tab_images_uploader_uploadfiles" href="javascript:;" class="btn btn-primary">
        <i class="fa fa-share"></i> Upload Files </a>
    </div>
    <div class="row">
        <div id="tab_images_uploader_filelist" class="col-md-12 col-sm-12"> </div>
    </div>
    <table class="table table-bordered table-hover" id="listImage">
        <thead>
            <tr role="row" class="heading">
                <th width="8%"> Addtional Image </th>
                <th width="25%"> Label </th>
                <th width="10%"> </th>
            </tr>
        </thead>
        <tbody>
            <?php
            // id
            
            if ($images){
                
            foreach($images as $i){
            ?>
            <tr id="<?php echo $i->id ?>">
                <td>
                    <a href="<? echo ROOT . $i->image?>" class="fancybox-button" data-rel="fancybox-button">
                        <img class="img-responsive" src="<?php echo ROOT . $i->image_thumbs?>" alt=""> </a>
                </td>
                <td>
                    <input type="hidden" value="<?php echo $i->id ?>" name="imageid[]" />
                    <input type="hidden" name="image[]" value=""<?php echo $i->image ?>"/>
                    <input type="hidden" name="imagethumbs[]" value=""<?php echo $i->image_thumbs ?>"/>
                    <input type="text" class="form-control" name="imageTitle[]" value="<?php echo $i->label?>"> 
                </td>                                                                                                                        
                <td>
                    <a href="javascript:;" class="btn btn-default btn-sm removeimage" data-url="<?php echo site_url('product')?>" data-trid="<?php echo $i->id ?>" data-id="<?php echo $i->id ?>">
                    <i class="fa fa-times"></i> Remove </a>
                </td>
            </tr>
            <?php } } ?>                                                                                                                                
        </tbody>
    </table>
</div>
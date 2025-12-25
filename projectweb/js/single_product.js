function Show(i){
	
	var id = (i);
	
	if (id!=""){
		location.href = ("single_product.php?id=" + id );
	}
	else
	{
		location.href = ("404.html");
	}
}
<?php
// Lớp Book kế thừa từ lớp Db (đã định nghĩa trước đó)
// => có thể sử dụng các phương thức kết nối và truy vấn CSDL của Db
class Book extends Db
{
	public function getAll()
	{
		$sql = "select b.book_id, b.book_name, b.description, b.price, b.img,
				p.pub_name, c.cat_name
			from book as b
			left join publisher as p on p.pub_id = b.pub_id
			left join category as c on c.cat_id = b.cat_id
			order by b.book_name";
		return $this->select($sql);
	}

	public function getCategories()
	{
		return $this->select("select cat_id, cat_name from category order by cat_name");
	}

	public function getPublishers()
	{
		return $this->select("select pub_id, pub_name from publisher order by pub_name");
	}

	public function insertBook($data)
	{
		$sql = "insert into book (book_id, book_name, description, price, img, pub_id, cat_id)
			values (:book_id, :book_name, :description, :price, :img, :pub_id, :cat_id)";
		return $this->insert($sql, array(
			':book_id' => $data['book_id'],
			':book_name' => $data['book_name'],
			':description' => $data['description'],
			':price' => $data['price'],
			':img' => $data['img'],
			':pub_id' => $data['pub_id'],
			':cat_id' => $data['cat_id']
		));
	}

	public function deleteBook($bookId)
	{
		return $this->delete(
			"delete from book where book_id = :book_id",
			array(':book_id' => $bookId)
		);
	}

	// Hàm lấy ngẫu nhiên $n quyển sách từ bảng book
	public function getRand($n)
	{
		// Câu lệnh SQL: chọn các cột book_id, book_name, img
		// sắp xếp ngẫu nhiên (order by rand()) và giới hạn số lượng $n
		$sql = "select book_id, book_name, img from book order by rand() limit 0, $n ";
		// Gọi phương thức select() của lớp Db để thực thi câu lệnh
		return $this->select($sql);
	}

	// Hàm lấy sách theo mã nhà xuất bản
	public function getByPubliser($manhaxb)
	{
		$sql = "select book_id, book_name, img 
            from book 
            where pub_id = :manhaxb 
            order by rand()";
		return $this->select($sql, [":manhaxb" => $manhaxb]);
	}
}

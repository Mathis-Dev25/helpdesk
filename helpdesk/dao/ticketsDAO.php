<?php

class ticketsDAO
{

    private PDO $db;


    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function showAllTickets()
    {


        $stmt = $this->db->prepare('SELECT * FROM tickets');
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }

    public function createTicket()
    {

        $id_Session = $_SESSION['user']['id'];
        $titre = $_POST['titre'];
        $description = $_POST['description'];
        $status = $_POST['status'];
        $priorite = $_POST['priorite'];

        $stmt = $this->db->prepare('INSERT INTO tickets (title, description, status, priority, created_at, updated_at, Id_users)
        VALUES
        (:titre, :description, :status, :priorite, NOW(), NOW(), :id_Session)');
        $stmt->execute([
            'titre' => $titre,
            'description' => $description,
            'status' => $status,
            'priorite' => $priorite,
            'id_Session' => $id_Session,

        ]);

    }

    public function deleteTickets()
    {
        $id_Tickets = $_POST['id_ticket'];

        $stmt = $this->db->prepare('DELETE FROM tickets WHERE Id_tickets = :id_ticket');
        $stmt->execute(['id_ticket' => $id_Tickets]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }
}

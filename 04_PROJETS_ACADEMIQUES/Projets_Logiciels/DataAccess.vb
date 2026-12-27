Imports MySql.Data.MySqlClient
Imports System.Windows.Forms

Module DataAccess

    ' Chaîne de connexion pour WampServer (MySQL)
    ' Base de données : bibliothequedb (sans accent, en minuscules)
    Public chConnection As String = "Server=localhost;Database=bibliothequedb;Uid=root;Pwd=;"

    Public connexion As MySqlConnection

    Public Sub InitialiserConnexion()
        connexion = New MySqlConnection(chConnection)
    End Sub

    Public Sub OuvrirConnexion()
        Try
            If connexion Is Nothing Then
                InitialiserConnexion()
            End If
            If connexion.State = ConnectionState.Closed Then
                connexion.Open()
            End If
        Catch ex As MySqlException
            MessageBox.Show("Erreur MySQL : " & ex.Message, "Erreur de connexion",
                            MessageBoxButtons.OK, MessageBoxIcon.Error)
        Catch ex As Exception
            MessageBox.Show("Erreur : " & ex.Message, "Erreur",
                            MessageBoxButtons.OK, MessageBoxIcon.Error)
        End Try
    End Sub

    Public Sub FermerConnexion()
        Try
            If connexion IsNot Nothing AndAlso connexion.State = ConnectionState.Open Then
                connexion.Close()
            End If
        Catch ex As Exception
            MessageBox.Show("Erreur fermeture : " & ex.Message, "Erreur",
                            MessageBoxButtons.OK, MessageBoxIcon.Error)
        End Try
    End Sub

    ' ------------------------------------------------------------
    '  Méthodes CRUD pour la table livres
    ' ------------------------------------------------------------

    Public Function ListerLivres() As DataTable
        Dim table As New DataTable()
        Try
            OuvrirConnexion()
            Dim query As String = "SELECT IdLivre, Titre, Auteur, AnneePublication, Genre, ISBN, Quantite FROM livres ORDER BY Titre"
            Using cmd As New MySqlCommand(query, connexion)
                Using da As New MySqlDataAdapter(cmd)
                    da.Fill(table)
                End Using
            End Using
        Catch ex As Exception
            MessageBox.Show("Erreur liste : " & ex.Message)
        Finally
            FermerConnexion()
        End Try
        Return table
    End Function

    Public Function RechercherLivres(recherche As String) As DataTable
        Dim table As New DataTable()
        Try
            OuvrirConnexion()
            Dim query As String = "SELECT IdLivre, Titre, Auteur, AnneePublication, Genre, ISBN, Quantite FROM livres WHERE Titre LIKE @rech OR Auteur LIKE @rech"
            Using cmd As New MySqlCommand(query, connexion)
                cmd.Parameters.AddWithValue("@rech", "%" & recherche & "%")
                Using da As New MySqlDataAdapter(cmd)
                    da.Fill(table)
                End Using
            End Using
        Catch ex As Exception
            MessageBox.Show("Erreur recherche : " & ex.Message)
        Finally
            FermerConnexion()
        End Try
        Return table
    End Function

    Public Function AjouterLivre(titre As String, auteur As String, annee As Integer, genre As String, isbn As String, quantite As Integer) As Boolean
        Try
            OuvrirConnexion()
            Dim query As String = "INSERT INTO livres (Titre, Auteur, AnneePublication, Genre, ISBN, Quantite) VALUES (@titre, @auteur, @annee, @genre, @isbn, @quantite)"
            Using cmd As New MySqlCommand(query, connexion)
                cmd.Parameters.AddWithValue("@titre", titre)
                cmd.Parameters.AddWithValue("@auteur", auteur)
                cmd.Parameters.AddWithValue("@annee", annee)
                cmd.Parameters.AddWithValue("@genre", genre)
                cmd.Parameters.AddWithValue("@isbn", If(String.IsNullOrWhiteSpace(isbn), DBNull.Value, isbn))
                cmd.Parameters.AddWithValue("@quantite", quantite)
                Return cmd.ExecuteNonQuery() > 0
            End Using
        Catch ex As Exception
            MessageBox.Show("Erreur ajout : " & ex.Message)
            Return False
        Finally
            FermerConnexion()
        End Try
    End Function

    Public Function ModifierLivre(id As Integer, titre As String, auteur As String, annee As Integer, genre As String, isbn As String, quantite As Integer) As Boolean
        Try
            OuvrirConnexion()
            Dim query As String = "UPDATE livres SET Titre=@titre, Auteur=@auteur, AnneePublication=@annee, Genre=@genre, ISBN=@isbn, Quantite=@quantite WHERE IdLivre=@id"
            Using cmd As New MySqlCommand(query, connexion)
                cmd.Parameters.AddWithValue("@id", id)
                cmd.Parameters.AddWithValue("@titre", titre)
                cmd.Parameters.AddWithValue("@auteur", auteur)
                cmd.Parameters.AddWithValue("@annee", annee)
                cmd.Parameters.AddWithValue("@genre", genre)
                cmd.Parameters.AddWithValue("@isbn", If(String.IsNullOrWhiteSpace(isbn), DBNull.Value, isbn))
                cmd.Parameters.AddWithValue("@quantite", quantite)
                Return cmd.ExecuteNonQuery() > 0
            End Using
        Catch ex As Exception
            MessageBox.Show("Erreur modification : " & ex.Message)
            Return False
        Finally
            FermerConnexion()
        End Try
    End Function

    Public Function SupprimerLivre(id As Integer) As Boolean
        Try
            OuvrirConnexion()
            Dim query As String = "DELETE FROM livres WHERE IdLivre=@id"
            Using cmd As New MySqlCommand(query, connexion)
                cmd.Parameters.AddWithValue("@id", id)
                Return cmd.ExecuteNonQuery() > 0
            End Using
        Catch ex As Exception
            MessageBox.Show("Erreur suppression : " & ex.Message)
            Return False
        Finally
            FermerConnexion()
        End Try
    End Function

    Public Function GetGenres() As DataTable
        Dim table As New DataTable()
        Try
            OuvrirConnexion()
            Dim query As String = "SELECT DISTINCT Genre FROM livres ORDER BY Genre"
            Using cmd As New MySqlCommand(query, connexion)
                Using da As New MySqlDataAdapter(cmd)
                    da.Fill(table)
                End Using
            End Using
        Catch ex As Exception
            MessageBox.Show("Erreur genres : " & ex.Message)
        Finally
            FermerConnexion()
        End Try
        Return table
    End Function

End Module
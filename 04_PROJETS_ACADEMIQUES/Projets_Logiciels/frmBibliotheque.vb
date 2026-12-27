Imports System.Data
Imports System.Windows.Forms

Public Class frmBibliotheque

    Private idLivreEnCours As Integer = -1  ' -1 = nouveau livre

    Private Sub frmBibliotheque_Load(sender As Object, e As EventArgs) Handles MyBase.Load
        RafraichirListe()
        ChargerGenres()
        lblStatus.Text = "Prêt"
    End Sub

    Private Sub RafraichirListe()
        Try
            Dim table As DataTable = DataAccess.ListerLivres()
            dgvLivres.DataSource = table
            If table.Rows.Count > 0 AndAlso dgvLivres.Columns.Contains("IdLivre") Then
                dgvLivres.Columns("IdLivre").Visible = False
            End If
        Catch ex As Exception
            MessageBox.Show("Erreur lors du chargement : " & ex.Message, "Erreur", MessageBoxButtons.OK, MessageBoxIcon.Error)
        End Try
    End Sub

    Private Sub ChargerGenres()
        cmbGenre.Items.Clear()
        cmbGenre.Items.AddRange({"Roman", "Science-fiction", "Poésie", "Théâtre", "Politique", "Biographie", "Histoire", "LIT", "Contes"})
    End Sub

    Private Sub btnRechercher_Click(sender As Object, e As EventArgs) Handles btnRechercher.Click
        Dim recherche = txtRecherche.Text.Trim
        Try
            If recherche = "" Then
                RafraichirListe()
            Else
                dgvLivres.DataSource = RechercherLivres(recherche)
            End If
            lblStatus.Text = $"{dgvLivres.Rows.Count} livre(s) trouvé(s)"
        Catch ex As Exception
            MessageBox.Show("Erreur recherche : " & ex.Message, "Erreur", MessageBoxButtons.OK, MessageBoxIcon.Error)
        End Try
    End Sub

    Private Sub btnAjouter_Click(sender As Object, e As EventArgs) Handles btnAjouter.Click
        If Not ValiderChamps() Then Return

        Dim annee As Integer
        If Not Integer.TryParse(txtAnnee.Text.Trim(), annee) Then
            MessageBox.Show("Année invalide", "Erreur", MessageBoxButtons.OK, MessageBoxIcon.Warning)
            txtAnnee.Focus()
            Return
        End If

        Dim succes As Boolean = False
        Try
            succes = DataAccess.AjouterLivre(
                txtTitre.Text.Trim(),
                txtAuteur.Text.Trim(),
                annee,
                cmbGenre.SelectedItem.ToString(),
                txtISBN.Text.Trim(),
                CInt(NumQuantite.Value)
            )
        Catch ex As Exception
            MessageBox.Show("Erreur lors de l'ajout : " & ex.Message, "Erreur", MessageBoxButtons.OK, MessageBoxIcon.Error)
            Return
        End Try

        If succes Then
            MessageBox.Show("Livre ajouté avec succès", "Succès", MessageBoxButtons.OK, MessageBoxIcon.Information)
            ViderChamps()
            RafraichirListe()
            DesactiverBoutonsModification()
        End If
    End Sub

    Private Sub btnModifier_Click(sender As Object, e As EventArgs) Handles btnModifier.Click
        If idLivreEnCours = -1 Then
            MessageBox.Show("Sélectionnez un livre à modifier", "Info", MessageBoxButtons.OK, MessageBoxIcon.Information)
            Return
        End If
        If Not ValiderChamps() Then Return

        Dim annee As Integer
        If Not Integer.TryParse(txtAnnee.Text.Trim(), annee) Then
            MessageBox.Show("Année invalide", "Erreur", MessageBoxButtons.OK, MessageBoxIcon.Warning)
            txtAnnee.Focus()
            Return
        End If

        Dim succes As Boolean = False
        Try
            succes = DataAccess.ModifierLivre(
                idLivreEnCours,
                txtTitre.Text.Trim(),
                txtAuteur.Text.Trim(),
                annee,
                cmbGenre.SelectedItem.ToString(),
                txtISBN.Text.Trim(),
                CInt(NumQuantite.Value)
            )
        Catch ex As Exception
            MessageBox.Show("Erreur lors de la modification : " & ex.Message, "Erreur", MessageBoxButtons.OK, MessageBoxIcon.Error)
            Return
        End Try

        If succes Then
            MessageBox.Show("Livre modifié", "Succès", MessageBoxButtons.OK, MessageBoxIcon.Information)
            ViderChamps()
            RafraichirListe()
            DesactiverBoutonsModification()
        End If
    End Sub

    Private Sub btnSupprimer_Click(sender As Object, e As EventArgs) Handles btnSupprimer.Click
        If idLivreEnCours = -1 Then
            MessageBox.Show("Sélectionnez un livre à supprimer", "Info", MessageBoxButtons.OK, MessageBoxIcon.Information)
            Return
        End If

        If MessageBox.Show("Supprimer définitivement ce livre ?", "Confirmation", MessageBoxButtons.YesNo, MessageBoxIcon.Question) = DialogResult.Yes Then
            Try
                If DataAccess.SupprimerLivre(idLivreEnCours) Then
                    MessageBox.Show("Livre supprimé", "Succès", MessageBoxButtons.OK, MessageBoxIcon.Information)
                    ViderChamps()
                    RafraichirListe()
                    DesactiverBoutonsModification()
                End If
            Catch ex As Exception
                MessageBox.Show("Erreur lors de la suppression : " & ex.Message, "Erreur", MessageBoxButtons.OK, MessageBoxIcon.Error)
            End Try
        End If
    End Sub

    Private Sub btnVider_Click(sender As Object, e As EventArgs) Handles btnVider.Click
        ViderChamps()
        DesactiverBoutonsModification()
        txtRecherche.Clear()
        RafraichirListe()
        lblStatus.Text = "Prêt"
    End Sub

    Private Sub dgvLivres_CellClick(sender As Object, e As DataGridViewCellEventArgs) Handles dgvLivres.CellClick
        If e.RowIndex >= 0 Then
            Dim row As DataGridViewRow = dgvLivres.Rows(e.RowIndex)
            If row.IsNewRow Then Return

            idLivreEnCours = Convert.ToInt32(row.Cells("IdLivre").Value)
            txtTitre.Text = row.Cells("Titre").Value.ToString()
            txtAuteur.Text = row.Cells("Auteur").Value.ToString()
            txtAnnee.Text = row.Cells("AnneePublication").Value.ToString()
            cmbGenre.Text = row.Cells("Genre").Value.ToString()
            txtISBN.Text = If(row.Cells("ISBN").Value Is DBNull.Value, "", row.Cells("ISBN").Value.ToString())
            NumQuantite.Value = Convert.ToInt32(row.Cells("Quantite").Value)

            btnModifier.Enabled = True
            btnSupprimer.Enabled = True
        End If
    End Sub

    Private Function ValiderChamps() As Boolean
        If String.IsNullOrWhiteSpace(txtTitre.Text) Then
            MessageBox.Show("Veuillez saisir le titre", "Champ requis", MessageBoxButtons.OK, MessageBoxIcon.Warning)
            txtTitre.Focus()
            Return False
        End If
        If String.IsNullOrWhiteSpace(txtAuteur.Text) Then
            MessageBox.Show("Veuillez saisir l'auteur", "Champ requis", MessageBoxButtons.OK, MessageBoxIcon.Warning)
            txtAuteur.Focus()
            Return False
        End If
        Dim an As Integer
        If Not Integer.TryParse(txtAnnee.Text.Trim(), an) OrElse an < 1000 OrElse an > DateTime.Now.Year Then
            MessageBox.Show("Année invalide (ex: 2024)", "Erreur", MessageBoxButtons.OK, MessageBoxIcon.Warning)
            txtAnnee.Focus()
            Return False
        End If
        If cmbGenre.SelectedIndex = -1 Then
            MessageBox.Show("Choisissez un genre", "Champ requis", MessageBoxButtons.OK, MessageBoxIcon.Warning)
            cmbGenre.Focus()
            Return False
        End If
        Return True
    End Function

    Private Sub ViderChamps()
        txtTitre.Clear()
        txtAuteur.Clear()
        txtAnnee.Clear()
        cmbGenre.SelectedIndex = -1
        txtISBN.Clear()
        NumQuantite.Value = 1
        idLivreEnCours = -1
    End Sub

    Private Sub DesactiverBoutonsModification()
        btnModifier.Enabled = False
        btnSupprimer.Enabled = False
    End Sub

End Class
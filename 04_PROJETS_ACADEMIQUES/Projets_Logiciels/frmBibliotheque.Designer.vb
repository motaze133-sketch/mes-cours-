<Global.Microsoft.VisualBasic.CompilerServices.DesignerGenerated()>
Partial Class frmBibliotheque
    Inherits System.Windows.Forms.Form

    'Form overrides dispose to clean up the component list.
    <System.Diagnostics.DebuggerNonUserCode()>
    Protected Overrides Sub Dispose(disposing As Boolean)
        Try
            If disposing AndAlso components IsNot Nothing Then
                components.Dispose()
            End If
        Finally
            MyBase.Dispose(disposing)
        End Try
    End Sub

    'Required by the Windows Form Designer
    Private components As System.ComponentModel.IContainer

    'NOTE: The following procedure is required by the Windows Form Designer
    'It can be modified using the Windows Form Designer.
    'Do not modify it using the code editor.
    <System.Diagnostics.DebuggerStepThrough()>
    Private Sub InitializeComponent()
        btnRechercher = New Button()
        gbRecherche = New GroupBox()
        txtRecherche = New TextBox()
        gbSaisie = New GroupBox()
        GroupBox1 = New GroupBox()
        dgvLivres = New DataGridView()
        StatusStrip1 = New StatusStrip()
        lblStatus = New ToolStripStatusLabel()
        btnVider = New Button()
        btnSupprimer = New Button()
        btnModifier = New Button()
        btnAjouter = New Button()
        txtAuteur = New TextBox()
        Label5 = New Label()
        NumQuantite = New NumericUpDown()
        Label4 = New Label()
        txtISBN = New TextBox()
        Label3 = New Label()
        cmbGenre = New ComboBox()
        Label2 = New Label()
        txtAnnee = New TextBox()
        Label1 = New Label()
        lblTitre = New Label()
        txtTitre = New TextBox()
        gbRecherche.SuspendLayout()
        gbSaisie.SuspendLayout()
        GroupBox1.SuspendLayout()
        CType(dgvLivres, ComponentModel.ISupportInitialize).BeginInit()
        StatusStrip1.SuspendLayout()
        CType(NumQuantite, ComponentModel.ISupportInitialize).BeginInit()
        SuspendLayout()
        ' 
        ' btnRechercher
        ' 
        btnRechercher.BackColor = Color.Gray
        btnRechercher.Location = New Point(270, 22)
        btnRechercher.Name = "btnRechercher"
        btnRechercher.Size = New Size(112, 34)
        btnRechercher.TabIndex = 0
        btnRechercher.Text = "Rechercher"
        btnRechercher.UseVisualStyleBackColor = False
        ' 
        ' gbRecherche
        ' 
        gbRecherche.Controls.Add(txtRecherche)
        gbRecherche.Controls.Add(btnRechercher)
        gbRecherche.Location = New Point(12, 12)
        gbRecherche.Name = "gbRecherche"
        gbRecherche.Size = New Size(400, 92)
        gbRecherche.TabIndex = 1
        gbRecherche.TabStop = False
        gbRecherche.Text = "Rechercher un livre"
        ' 
        ' txtRecherche
        ' 
        txtRecherche.Location = New Point(10, 25)
        txtRecherche.Name = "txtRecherche"
        txtRecherche.Size = New Size(250, 31)
        txtRecherche.TabIndex = 2
        ' 
        ' gbSaisie
        ' 
        gbSaisie.Controls.Add(GroupBox1)
        gbSaisie.Controls.Add(StatusStrip1)
        gbSaisie.Controls.Add(btnVider)
        gbSaisie.Controls.Add(btnSupprimer)
        gbSaisie.Controls.Add(btnModifier)
        gbSaisie.Controls.Add(btnAjouter)
        gbSaisie.Controls.Add(txtAuteur)
        gbSaisie.Controls.Add(Label5)
        gbSaisie.Controls.Add(NumQuantite)
        gbSaisie.Controls.Add(Label4)
        gbSaisie.Controls.Add(txtISBN)
        gbSaisie.Controls.Add(Label3)
        gbSaisie.Controls.Add(cmbGenre)
        gbSaisie.Controls.Add(Label2)
        gbSaisie.Controls.Add(txtAnnee)
        gbSaisie.Controls.Add(Label1)
        gbSaisie.Controls.Add(lblTitre)
        gbSaisie.Controls.Add(txtTitre)
        gbSaisie.Location = New Point(12, 80)
        gbSaisie.Name = "gbSaisie"
        gbSaisie.Size = New Size(898, 548)
        gbSaisie.TabIndex = 2
        gbSaisie.TabStop = False
        gbSaisie.Text = "Informations du livre"
        ' 
        ' GroupBox1
        ' 
        GroupBox1.Controls.Add(dgvLivres)
        GroupBox1.Location = New Point(456, 146)
        GroupBox1.Name = "GroupBox1"
        GroupBox1.Size = New Size(442, 367)
        GroupBox1.TabIndex = 3
        GroupBox1.TabStop = False
        GroupBox1.Text = "Liste des livres"
        ' 
        ' dgvLivres
        ' 
        dgvLivres.AllowUserToAddRows = False
        dgvLivres.AllowUserToDeleteRows = False
        dgvLivres.ColumnHeadersHeightSizeMode = DataGridViewColumnHeadersHeightSizeMode.AutoSize
        dgvLivres.Location = New Point(8, 34)
        dgvLivres.Name = "dgvLivres"
        dgvLivres.ReadOnly = True
        dgvLivres.RowHeadersWidth = 62
        dgvLivres.SelectionMode = DataGridViewSelectionMode.FullRowSelect
        dgvLivres.Size = New Size(436, 331)
        dgvLivres.TabIndex = 3
        ' 
        ' StatusStrip1
        ' 
        StatusStrip1.ImageScalingSize = New Size(24, 24)
        StatusStrip1.Items.AddRange(New ToolStripItem() {lblStatus})
        StatusStrip1.Location = New Point(3, 513)
        StatusStrip1.Name = "StatusStrip1"
        StatusStrip1.Size = New Size(892, 32)
        StatusStrip1.TabIndex = 14
        StatusStrip1.Text = "StatusStrip1"
        ' 
        ' lblStatus
        ' 
        lblStatus.Name = "lblStatus"
        lblStatus.Size = New Size(877, 25)
        lblStatus.Spring = True
        lblStatus.Text = "prêt"
        ' 
        ' btnVider
        ' 
        btnVider.BackColor = Color.Gray
        btnVider.Location = New Point(166, 435)
        btnVider.Name = "btnVider"
        btnVider.Size = New Size(112, 34)
        btnVider.TabIndex = 13
        btnVider.Text = "Vider"
        btnVider.UseVisualStyleBackColor = False
        ' 
        ' btnSupprimer
        ' 
        btnSupprimer.BackColor = Color.Coral
        btnSupprimer.Enabled = False
        btnSupprimer.Location = New Point(10, 435)
        btnSupprimer.Name = "btnSupprimer"
        btnSupprimer.Size = New Size(112, 34)
        btnSupprimer.TabIndex = 12
        btnSupprimer.Text = "Supprimer"
        btnSupprimer.UseVisualStyleBackColor = False
        ' 
        ' btnModifier
        ' 
        btnModifier.BackColor = Color.Yellow
        btnModifier.Enabled = False
        btnModifier.Location = New Point(166, 365)
        btnModifier.Name = "btnModifier"
        btnModifier.Size = New Size(112, 34)
        btnModifier.TabIndex = 11
        btnModifier.Text = "Modifier"
        btnModifier.UseVisualStyleBackColor = False
        ' 
        ' btnAjouter
        ' 
        btnAjouter.BackColor = Color.Lime
        btnAjouter.Location = New Point(10, 365)
        btnAjouter.Name = "btnAjouter"
        btnAjouter.Size = New Size(112, 34)
        btnAjouter.TabIndex = 10
        btnAjouter.Text = "Ajouter"
        btnAjouter.UseVisualStyleBackColor = False
        ' 
        ' txtAuteur
        ' 
        txtAuteur.Location = New Point(83, 78)
        txtAuteur.Name = "txtAuteur"
        txtAuteur.Size = New Size(250, 31)
        txtAuteur.TabIndex = 9
        ' 
        ' Label5
        ' 
        Label5.AutoSize = True
        Label5.Location = New Point(10, 78)
        Label5.Name = "Label5"
        Label5.Size = New Size(74, 25)
        Label5.TabIndex = 8
        Label5.Text = "Auteur :"
        Label5.TextAlign = ContentAlignment.BottomCenter
        ' 
        ' NumQuantite
        ' 
        NumQuantite.Location = New Point(112, 274)
        NumQuantite.Maximum = New Decimal(New Integer() {999, 0, 0, 0})
        NumQuantite.Name = "NumQuantite"
        NumQuantite.Size = New Size(180, 31)
        NumQuantite.TabIndex = 7
        NumQuantite.Value = New Decimal(New Integer() {1, 0, 0, 0})
        ' 
        ' Label4
        ' 
        Label4.AutoSize = True
        Label4.Location = New Point(6, 274)
        Label4.Name = "Label4"
        Label4.Size = New Size(89, 25)
        Label4.TabIndex = 6
        Label4.Text = "Quantité :"
        ' 
        ' txtISBN
        ' 
        txtISBN.Location = New Point(75, 225)
        txtISBN.Name = "txtISBN"
        txtISBN.Size = New Size(182, 31)
        txtISBN.TabIndex = 5
        ' 
        ' Label3
        ' 
        Label3.AutoSize = True
        Label3.Location = New Point(10, 231)
        Label3.Name = "Label3"
        Label3.Size = New Size(59, 25)
        Label3.TabIndex = 4
        Label3.Text = "ISBN :"
        ' 
        ' cmbGenre
        ' 
        cmbGenre.FormattingEnabled = True
        cmbGenre.Items.AddRange(New Object() {"Roman", "Science-fiction", "Conte", "Poésie", "Théâtre", "Policier", "Biographie"})
        cmbGenre.Location = New Point(79, 174)
        cmbGenre.Name = "cmbGenre"
        cmbGenre.Size = New Size(182, 33)
        cmbGenre.TabIndex = 3
        ' 
        ' Label2
        ' 
        Label2.AutoSize = True
        Label2.Location = New Point(6, 174)
        Label2.Name = "Label2"
        Label2.Size = New Size(67, 25)
        Label2.TabIndex = 3
        Label2.Text = "Genre :"
        ' 
        ' txtAnnee
        ' 
        txtAnnee.Location = New Point(83, 131)
        txtAnnee.Name = "txtAnnee"
        txtAnnee.Size = New Size(100, 31)
        txtAnnee.TabIndex = 3
        ' 
        ' Label1
        ' 
        Label1.AutoSize = True
        Label1.Location = New Point(6, 131)
        Label1.Name = "Label1"
        Label1.Size = New Size(71, 25)
        Label1.TabIndex = 3
        Label1.Text = "Année :"
        ' 
        ' lblTitre
        ' 
        lblTitre.AutoSize = True
        lblTitre.Location = New Point(10, 33)
        lblTitre.Name = "lblTitre"
        lblTitre.Size = New Size(55, 25)
        lblTitre.TabIndex = 3
        lblTitre.Text = "Titre :"
        lblTitre.TextAlign = ContentAlignment.BottomCenter
        ' 
        ' txtTitre
        ' 
        txtTitre.Location = New Point(71, 33)
        txtTitre.Name = "txtTitre"
        txtTitre.Size = New Size(250, 31)
        txtTitre.TabIndex = 2
        ' 
        ' frmBibliotheque
        ' 
        AutoScaleDimensions = New SizeF(10.0F, 25.0F)
        AutoScaleMode = AutoScaleMode.Font
        ClientSize = New Size(954, 651)
        Controls.Add(gbSaisie)
        Controls.Add(gbRecherche)
        Name = "frmBibliotheque"
        Text = "frmBibliotheque.vb"
        gbRecherche.ResumeLayout(False)
        gbRecherche.PerformLayout()
        gbSaisie.ResumeLayout(False)
        gbSaisie.PerformLayout()
        GroupBox1.ResumeLayout(False)
        CType(dgvLivres, ComponentModel.ISupportInitialize).EndInit()
        StatusStrip1.ResumeLayout(False)
        StatusStrip1.PerformLayout()
        CType(NumQuantite, ComponentModel.ISupportInitialize).EndInit()
        ResumeLayout(False)
    End Sub

    Friend WithEvents btnRechercher As Button
    Friend WithEvents gbRecherche As GroupBox
    Friend WithEvents txtRecherche As TextBox
    Friend WithEvents gbSaisie As GroupBox
    Friend WithEvents txtTitre As TextBox
    Friend WithEvents lblTitre As Label
    Friend WithEvents txtAnnee As TextBox
    Friend WithEvents Label1 As Label
    Friend WithEvents Label2 As Label
    Friend WithEvents cmbGenre As ComboBox
    Friend WithEvents Label3 As Label
    Friend WithEvents txtISBN As TextBox
    Friend WithEvents NumQuantite As NumericUpDown
    Friend WithEvents Label4 As Label
    Friend WithEvents Label5 As Label
    Friend WithEvents txtAuteur As TextBox
    Friend WithEvents btnModifier As Button
    Friend WithEvents btnAjouter As Button
    Friend WithEvents btnSupprimer As Button
    Friend WithEvents btnVider As Button
    Friend WithEvents dgvLivres As DataGridView
    Friend WithEvents StatusStrip1 As StatusStrip
    Friend WithEvents lblStatus As ToolStripStatusLabel
    Friend WithEvents GroupBox1 As GroupBox

End Class
